<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\PlanPayment;
use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Spatie\Permission\PermissionRegistrar;

/** Plan chalu karne aur payment jaanchne ka ek hi raasta. Web, app aur register sab yahin se aate hain. */
class PlanActivationService
{
    public function trialDays(): int
    {
        return max(1, (int) config('services.plans.trial_days', 7));
    }

    /**
     * Signature, rakam, plan aur payment ki sthiti Razorpay se poochkar pakka karta hai.
     * Ek payment sirf ek hi baar kaam aati hai.
     */
    public function recordRazorpayPayment(Plan $plan, string $orderId, string $paymentId, string $signature, ?User $user, ?string $name, ?string $email): PlanPayment
    {
        $secret = (string) config('services.razorpay.secret');
        if ($secret === '' || ! hash_equals(hash_hmac('sha256', $orderId.'|'.$paymentId, $secret), $signature)) {
            throw new RuntimeException('Payment verification failed.');
        }

        $api     = Http::withBasicAuth((string) config('services.razorpay.key'), $secret)->acceptJson()->timeout(25);
        $order   = $api->get('https://api.razorpay.com/v1/orders/'.rawurlencode($orderId))->throw()->json();
        $payment = $api->get('https://api.razorpay.com/v1/payments/'.rawurlencode($paymentId))->throw()->json();

        $sahi = ($payment['order_id'] ?? null) === $orderId
            && (string) data_get($order, 'notes.plan_id') === (string) $plan->id
            && ($payment['currency'] ?? '') === 'INR'
            && (int) ($payment['amount'] ?? 0) === (int) ($order['amount'] ?? -1);
        if (! $sahi) {
            throw new RuntimeException('Ye payment is plan ki nahi hai.');
        }
        if (! in_array($payment['status'] ?? '', ['captured', 'authorized'], true)) {
            throw new RuntimeException('Payment abhi poori nahi hui.');
        }

        return DB::transaction(function () use ($plan, $orderId, $paymentId, $signature, $user, $name, $email, $payment) {
            if (PlanPayment::where('transaction_id', $paymentId)->lockForUpdate()->exists()) {
                throw new RuntimeException('Is payment se plan pehle hi chalu ho chuka hai.');
            }

            return PlanPayment::create([
                'transaction_id'   => $paymentId,
                'plan_id'          => $plan->id,
                'user_id'          => $user?->id,
                'payment_status'   => 'success',
                'payment_gateway'  => 'razorpay',
                'payment_method'   => 'online',
                'amount'           => ((int) $payment['amount']) / 100,
                'name'             => $name,
                'email'            => $email,
                'gateway_response' => [
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'razorpay_signature'  => $signature,
                    'status'              => $payment['status'],
                ],
            ]);
        });
    }

    public function activate(User $user, ?int $businessId, Plan $plan, bool $trial = false): UserPlan
    {
        return DB::transaction(function () use ($user, $businessId, $plan, $trial) {
            UserPlan::query()
                ->when($businessId, fn ($q) => $q->where('business_id', $businessId))
                ->when(! $businessId, fn ($q) => $q->where('user_id', $user->id)->whereNull('business_id'))
                ->whereIn('status', ['active', 'trial'])
                ->update(['status' => 'inactive']);

            $userPlan = UserPlan::create([
                'business_id'      => $businessId,
                'user_id'          => $user->id,
                'plan_id'          => $plan->id,
                'number_of_office' => $plan->number_of_office ?? 1,
                'number_of_user'   => $plan->number_of_user ?? 1,
                'start_date'       => Carbon::today(),
                'expiry_date'      => Carbon::today()->addDays($trial ? $this->trialDays() : (int) ($plan->duration_days ?: 30)),
                'status'           => $trial ? 'trial' : 'active',
            ]);

            app(PermissionRegistrar::class)->forgetCachedPermissions();
            $user->syncPermissions(
                $plan->permissions()->where('guard_name', 'web')->pluck('name')->filter()->unique()->values()->all()
            );
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $userPlan;
        });
    }

    /** Free trial ek user aur ek dukaan ko ek hi baar, aur paid plan chalte waqt nahi. */
    public function canStartTrial(User $user, ?int $businessId): bool
    {
        return ! UserPlan::query()
            ->where(fn ($q) => $q->where('user_id', $user->id)->when($businessId, fn ($w) => $w->orWhere('business_id', $businessId)))
            ->exists();
    }

    /** Session me rakhi payment sach me hui thi aur isi plan ki thi? Mile to user ke naam kar deta hai. */
    public function claimSessionPayment(?int $planId, User $user): bool
    {
        $paymentId = session('paid_razorpay_payment_id');
        if (! $planId || session('payment_done') !== true || ! $paymentId || (int) session('paid_plan_id') !== $planId) {
            return false;
        }

        return PlanPayment::where('transaction_id', $paymentId)->where('plan_id', $planId)
            ->where('payment_status', 'success')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $user->id))
            ->update(['user_id' => $user->id]) > 0;
    }

    /** App payment ke baad /choose-plan-save bulati hai. Us payment ka plan pehle se na mila ho. */
    public function hasUnusedPayment(User $user, Plan $plan): bool
    {
        $paid = PlanPayment::where('user_id', $user->id)->where('plan_id', $plan->id)->where('payment_status', 'success')->count();
        $used = UserPlan::where('user_id', $user->id)->where('plan_id', $plan->id)->whereIn('status', ['active', 'inactive'])->count();

        return $paid > $used || (float) $plan->price <= 0;
    }
}
