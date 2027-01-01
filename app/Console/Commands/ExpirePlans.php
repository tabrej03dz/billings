<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Console\Command;
use Spatie\Permission\PermissionRegistrar;

class ExpirePlans extends Command
{
    protected $signature = 'app:expire-plans {--apply : Sach me band karo. Iske bina sirf list dikhti hai}';

    protected $description = 'Jin dukaan ka plan ya trial khatam ho gaya hai unki list, aur --apply par plan band';

    public function handle(): int
    {
        $plans = UserPlan::with(['plan.permissions', 'user', 'business'])
            ->whereIn('status', ['active', 'trial'])
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', today())
            ->get();

        $this->table(['ID', 'Dukaan', 'Plan', 'Kab khatam', 'Kaisa'], $plans->map(fn ($p) => [
            $p->id, $p->business?->name ?? '-', $p->plan?->name ?? '-', (string) $p->expiry_date, $p->status,
        ])->all());

        if (! $this->option('apply')) {
            $this->info($plans->count().' plan khatam ho chuke hain. Kuch badla nahi. Band karne ke liye --apply lagaiye.');

            return self::SUCCESS;
        }

        foreach ($plans as $plan) {
            $plan->update(['status' => 'inactive']);

            $user = $plan->user;
            if (! $user || $user->isPlatformAdmin()) {
                continue;
            }
            $chaalu = UserPlan::where('user_id', $user->id)->whereIn('status', ['active', 'trial'])
                ->where(fn ($q) => $q->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', today()))->exists();
            if (! $chaalu && $plan->plan) {
                $user->permissions()->detach($plan->plan->permissions->pluck('id'));
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->info($plans->count().' plan band kiye.');

        return self::SUCCESS;
    }
}
