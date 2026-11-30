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

        if ((float) $invoice->total <= 0 || !$invoice->items()->exists()) {
            throw ValidationException::withMessages([
                'convert' => 'Quotation ka total aur items verify karein.',
            ]);
        }

        $total = round((float) $invoice->total, 2);
        $paymentData = [];
        $hasPayments = $invoice->payments()->exists();

        if ($hasPayments && (float) $invoice->received_amount <= 0) {
            $paid = round((float) $invoice->payments()->sum('received_total'), 2);

            if ($paid > 0) {
                $paymentData = [
                    'received_amount' => $paid,
                    'balance' => max(0, round($total - $paid, 2)),
                ];
            }
        }

        if (!$hasPayments && (float) $invoice->received_amount <= 0) {
            $sourceAmount = array_key_exists('source_payment_amount', $payload)
                ? $payload['source_payment_amount']
                : $billRequest->payment_amount;

            $received = round((float) ($sourceAmount ?? 0), 2);

            if ($received < 0 || $received > $total) {
                throw ValidationException::withMessages([
                    'convert' => 'Bill Request ka payment amount quotation total se verify karein.',
                ]);
            }

            if ($received > 0) {
                $method = strtolower(trim((string) $billRequest->payment_method));
                $method = match ($method) {
                    'online', 'neft', 'rtgs', 'imps', 'bank transfer', 'bank_transfer' => 'bank',
                    default => $method,
                };

                $column = match ($method) {
                    'cash' => 'cash_amount',
                    'upi', 'bank' => 'online_amount',
                    'card' => 'card_amount',
                    'cheque' => 'cheque_amount',
                    default => throw ValidationException::withMessages([
                        'convert' => 'Bill Request ka payment method verify karein.',
                    ]),
                };

                $invoice->payments()->create([
                    'business_id' => $business->id,
                    'client_id' => $invoice->client_id,
                    'total_value' => $total,
                    $column => $received,
                    'received_total' => $received,
                    'online_mode' => $column === 'online_amount' ? $method : null,
                    'online_ref' => $billRequest->transaction_id,
                    'bank_name' => $billRequest->bank,
                    'paid_at' => $billRequest->payment_date ?? now(),
                    'notes' => 'Payment imported from Bill Request',
                ]);

                $paymentData = [
                    'received_amount' => $received,
                    'balance' => round($total - $received, 2),
                    'payment_method' => $method,
                ];
            }
        }

        $date = now()->toDateString();
        $prefix = InvoiceNumber::previewPrefix($date, $business->invoice_base_prefix ?: 'INV');
        $number = InvoiceNumber::next((int) $business->id, $date, $prefix, 3, 'tax')['full'];

        $invoice->update([
            'invoice_type' => 'tax',
            'invoice_prefix' => $prefix,
            'invoice_number' => $number,
            'invoice_date' => $date,
            'pdf_url' => null,
            'updated_by' => $userId,
            ...$paymentData,
        ]);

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
}