<?php

namespace App\Services;

use App\Models\BillRequest;
use App\Models\Business;
use App\Models\Invoice;
use Illuminate\Validation\ValidationException;

class BillRequestTaxConversion
{
    public static function appliesTo(int $businessId): bool
    {
        return $businessId > 0
            && $businessId === (int) config('services.bill_request_invoice.business_id');
    }

    // Call this method inside a DB transaction.
    public function convert(
        BillRequest $billRequest,
        Business $business,
        int $userId,
        ?StockService $stock = null
    ): ?Invoice {
        $billRequest = BillRequest::query()
            ->lockForUpdate()
            ->findOrFail($billRequest->id);

        $linkedInvoices = Invoice::withoutGlobalScope('business')
            ->where('business_id', $business->id)
            ->where('bil_request_id', (string) $billRequest->id);

        $taxInvoice = (clone $linkedInvoices)
            ->where('invoice_type', 'tax')
            ->first();

        if ($taxInvoice) {
            return $taxInvoice;
        }

        $invoice = $linkedInvoices
            ->where('invoice_type', 'quotation')
            ->lockForUpdate()
            ->first();

        $payload = json_decode($billRequest->full_payload ?? '', true) ?: [];

        if (!$invoice) {
            $hasLinkedInvoice = Invoice::withoutGlobalScope('business')
                ->where('bil_request_id', (string) $billRequest->id)
                ->exists();

            if ($hasLinkedInvoice || !empty($payload['items']) || self::appliesTo((int) $business->id)) {
                throw ValidationException::withMessages([
                    'convert' => 'Selected business mein is Bill Request ki quotation nahi mili.',
                ]);
            }

            return null;
        }



        $date = now()->toDateString();
        $prefix = InvoiceNumber::previewPrefix($date, $business->invoice_base_prefix ?: 'INV');
        $number = InvoiceNumber::next((int) $business->id, $date, $prefix, 3, 'tax')['full'];

        $invoice->fill([
            'invoice_type' => 'tax',
            'invoice_prefix' => $prefix,
            'invoice_number' => $number,
            'invoice_date' => $date,
            'pdf_url' => null,
            'updated_by' => $userId,
        ]);

        $this->markFullyPaid($invoice, $billRequest);

        if ($stock) {
            $stock->recordSale($invoice->load('items'));
        }

        $api = json_decode($billRequest->api_response ?? '', true) ?: [];

        $billRequest->update([
            'status' => 'processed',
            'remarks' => 'Quotation converted to Tax Invoice: ' . $number,
            'api_response' => json_encode(array_replace($api, [
                'created_invoice_id' => $invoice->id,
                'created_invoice_number' => $number,
                'created_client_id' => $invoice->client_id,
                'invoice_type' => 'tax',
                'invoice_date' => $date,
                'processed_at' => now()->toDateTimeString(),
            ]), JSON_UNESCAPED_UNICODE),
        ]);

               return $invoice;
    }

    public function markFullyPaid(Invoice $invoice, BillRequest $billRequest): void
    {
        $total = round((float) $invoice->total, 2);

        $method = strtolower(trim((string) (
            $invoice->payment_method ?: $billRequest->payment_method
        )));

        $method = match ($method) {
            'online', 'neft', 'rtgs', 'imps', 'bank transfer', 'bank_transfer' => 'bank',
            default => $method,
        };

        $isOnline = in_array($method, ['upi', 'bank'], true);

        $invoice->fill([
            'received_amount' => $total,
            'balance' => 0,
            'payment_method' => $method !== '' ? $method : null,
        ])->save();

        $payment = $invoice->payments()
            ->latest('id')
            ->lockForUpdate()
            ->first();

        $paymentData = [
            'business_id' => $invoice->business_id,
            'client_id' => $invoice->client_id,
            'total_value' => $total,
            'received_total' => $total,
            'cash_amount' => $method === 'cash' ? $total : 0,
            'online_amount' => $isOnline ? $total : 0,
            'card_amount' => $method === 'card' ? $total : 0,
            'cheque_amount' => $method === 'cheque' ? $total : 0,
            'credit_sales_excess_amount' => 0,
            'advance_amount' => 0,
            'online_mode' => $isOnline ? $method : null,
            'online_ref' => $payment?->online_ref ?? $billRequest->transaction_id,
            'bank_name' => $payment?->bank_name ?? $billRequest->bank,
            'paid_at' => $payment?->paid_at ?? $billRequest->payment_date ?? now(),
            'notes' => $payment?->notes ?? 'Marked fully paid on Bill Request conversion',
        ];

        if ($payment) {
            $payment->update($paymentData);
        } else {
            $invoice->payments()->create($paymentData);
        }
    }
}