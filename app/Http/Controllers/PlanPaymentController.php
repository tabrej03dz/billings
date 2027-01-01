<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\PlanActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanPaymentController extends Controller
{

    public function show(Plan $plan)
    {
        return view('plans.payment', compact('plan'));
    }


    public function createOrder(Request $request, Plan $plan)
{
    try {

        /*
        |--------------------------------------------------------------------------
        | Base Amount
        |--------------------------------------------------------------------------
        */
        $basePrice = round((float) $plan->price, 2);


        /*
        |--------------------------------------------------------------------------
        | GST Rate
        |--------------------------------------------------------------------------
        | Plan me tax available ho to wahi use hoga.
        | Nahi ho to default 18%.
        */
        $gstRate = round((float) ($plan->tax ?? 18), 2);


        /*
        |--------------------------------------------------------------------------
        | GST Amount
        |--------------------------------------------------------------------------
        */
        $gstAmount = round(
            ($basePrice * $gstRate) / 100,
            2
        );


        /*
        |--------------------------------------------------------------------------
        | Final Payable Amount
        |--------------------------------------------------------------------------
        */
        $totalPayable = round(
            $basePrice + $gstAmount,
            2
        );


        /*
        |--------------------------------------------------------------------------
        | Razorpay Amount in Paise
        |--------------------------------------------------------------------------
        | Example:
        | ₹5900 = 590000 paise
        */
        $amount = (int) round(
            $totalPayable * 100
        );


        /*
        |--------------------------------------------------------------------------
        | Razorpay API
        |--------------------------------------------------------------------------
        */
        $api = new \Razorpay\Api\Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );


        /*
        |--------------------------------------------------------------------------
        | Safe Plan Name
        |--------------------------------------------------------------------------
        */
        $safePlanName = preg_replace(
            '/[^A-Za-z0-9 ]/',
            '',
            $plan->name
        );


        /*
        |--------------------------------------------------------------------------
        | Create Razorpay Order
        |--------------------------------------------------------------------------
        */
        $order = $api->order->create([

            'receipt' => 'plan_' . $plan->id . '_' . time(),

            'amount' => $amount,

            'currency' => 'INR',

            'notes' => [

                'plan_id' => (string) $plan->id,

                'plan_name' => $safePlanName,

                'base_price' => number_format(
                    $basePrice,
                    2,
                    '.',
                    ''
                ),

                'gst_rate' => number_format(
                    $gstRate,
                    2,
                    '.',
                    ''
                ),

                'gst_amount' => number_format(
                    $gstAmount,
                    2,
                    '.',
                    ''
                ),

                'total_payable' => number_format(
                    $totalPayable,
                    2,
                    '.',
                    ''
                ),
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Send Data to Frontend
        |--------------------------------------------------------------------------
        */
        return response()->json([

            'success' => true,

            'key' => config('services.razorpay.key'),

            'order_id' => $order['id'],

            /*
             * Razorpay amount PAISA me hai.
             */
            'amount' => $amount,

            'currency' => 'INR',

            'plan_name' => $safePlanName,

            /*
             * Ye values frontend/debugging ke liye rupees me hain.
             */
            'base_price' => $basePrice,

            'gst_rate' => $gstRate,

            'gst_amount' => $gstAmount,

            'total_payable' => $totalPayable,
        ]);

    } catch (\Throwable $e) {

        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Razorpay order create nahi ho paaya.',
        ], 500);
    }
}


    public function success(Request $request, Plan $plan, PlanActivationService $plans)
    {
        $data = $request->validate([
            'razorpay_order_id'   => 'required|string|max:60',
            'razorpay_payment_id' => 'required|string|max:60',
            'razorpay_signature'  => 'required|string|max:200',
            'name'                => 'nullable|string|max:255',
            'email'               => 'nullable|email|max:255',
        ]);

        $user = Auth::user();

        try {
            $plans->recordRazorpayPayment(
                $plan,
                $data['razorpay_order_id'],
                $data['razorpay_payment_id'],
                $data['razorpay_signature'],
                $user,
                $data['name'] ?? null,
                $data['email'] ?? null
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Payment ki jaanch abhi nahi ho paayi. Payment ID '.$data['razorpay_payment_id'].' support ko bhejiye.');
        }

        if (! $user) {
            session([
                'paid_plan_id'             => $plan->id,
                'paid_razorpay_payment_id' => $data['razorpay_payment_id'],
                'paid_name'                => $data['name'] ?? null,
                'paid_email'               => $data['email'] ?? null,
                'payment_done'             => true,
            ]);

            return redirect()
                ->route('user.register', ['plan_id' => $plan->id, 'trial' => 0, 'payment_done' => 1])
                ->with('success', 'Payment successful. Please create your account.');
        }

        $businessId = $user->current_business_id
            ?? session('active_business_id')
            ?? $user->businesses()->value('businesses.id');

        $plans->activate($user, $businessId ? (int) $businessId : null, $plan);

        return redirect()
            ->route($businessId ? 'bill-templates.choose' : 'business-profile.index')
            ->with('success', $businessId
                ? 'Payment successful. Plan activated.'
                : 'Payment successful. Ab apni dukaan ki jaankari bhariye.');
    }

}
