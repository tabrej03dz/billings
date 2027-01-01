<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\PlanPayment;
use App\Models\UserPlan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\Permission\PermissionRegistrar;
use App\Services\PlanActivationService;
use Razorpay\Api\Api;

class PlanPaymentController extends Controller
{
    public function createOrder(Request $request, Plan $plan)
    {
        try {
            $amount = (int) ($plan->price * 100);

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $order = $api->order->create([
                'receipt' => 'plan_' . $plan->id . '_' . time(),
                'amount' => $amount,
                'currency' => 'INR',
                'notes' => [
                    'plan_id' => (string) $plan->id,
                    'plan_name' => preg_replace('/[^A-Za-z0-9 ]/', '', $plan->name),
                ],
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully.',
                'key' => config('services.razorpay.key'),
                'order_id' => $order['id'],
                'amount' => $amount,
                'currency' => 'INR',
                'plan_id' => $plan->id,
                'plan_name' => preg_replace('/[^A-Za-z0-9 ]/', '', $plan->name),
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Order create failed.',
            ], 500);
        }
    }

    public function verifyPayment(Request $request, PlanActivationService $plans)
    {
        $data = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'razorpay_order_id' => 'required|string|max:60',
            'razorpay_payment_id' => 'required|string|max:60',
            'razorpay_signature' => 'required|string|max:200',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        // Ye route login se pehle bhi khula hai, isliye token ho to user khud pehchanna padta hai
        $user = auth('sanctum')->user();
        $plan = Plan::findOrFail($data['plan_id']);

        try {
            $plans->recordRazorpayPayment($plan, $data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'], $user, $data['name'] ?? null, $data['email'] ?? null);
        } catch (\RuntimeException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Payment ki jaanch abhi nahi ho paayi. Dobara koshish kijiye.'], 502);
        }

        $businessId = $user ? ($user->current_business_id ?? $user->businesses()->value('businesses.id')) : null;
        if ($user && $businessId) {
            $plans->activate($user, (int) $businessId, $plan);
        }

        return response()->json([
            'status' => true,
            'message' => 'Payment verified successfully.',
            'payment_done' => true,
            'plan' => [
                'id' => $plan->id,
                'name' => $plan->name,
                'price' => $plan->price,
                'duration_days' => $plan->duration_days,
            ],
        ]);
    }

    public function myActivePlan(Request $request)
    {
        $user = $request->user();

        $businessId = $user->current_business_id
            ?? $user->businesses()->pluck('businesses.id')->first();

        if (! $businessId) {
            return response()->json([
                'status' => false,
                'message' => 'Business not found.',
            ], 404);
        }

        $userPlan = UserPlan::with('plan')
            ->where('business_id', $businessId)
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'trial'])
            ->latest()
            ->first();

        if (! $userPlan) {
            return response()->json([
                'status' => false,
                'message' => 'No active plan found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'active_plan' => $userPlan,
        ]);
    }
}
