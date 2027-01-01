<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Spatie\Permission\Models\Role;

/** Dukaandaar sirf apni dukaan ke log sambhale, aur khud se zyada adhikaar kisi ko na de. */
trait LimitsUserManagement
{
    protected function guardTarget(User $actor, User $target): void
    {
        if ($actor->isPlatformAdmin()) {
            return;
        }
        abort_if($target->isPlatformAdmin(), 403);
        abort_unless($actor->is($target) || $actor->can('view all users') || $actor->sharesBusinessWith($target->id), 403);
    }

    /** @return int[] jo dukaan dene ka haq hai */
    protected function allowedBusinesses(User $actor, array $ids): array
    {
        $ids = array_map('intval', $ids);
        if ($actor->isPlatformAdmin() || $actor->can('view all businesses')) {
            return $ids;
        }
        $mine = $actor->businesses()->pluck('businesses.id')->map(fn ($i) => (int) $i)->all();
        abort_if(array_diff($ids, $mine) !== [], 403, 'Ye dukaan aapki nahi hai.');

        return $ids;
    }

    protected function guardRoles(User $actor, array $roles): void
    {
        $roles = array_values(array_filter($roles));
        if ($roles === [] || $actor->isPlatformAdmin()) {
            return;
        }
        abort_if(array_intersect(array_map('strtolower', $roles), [...User::PLATFORM_ROLES, 'admin']) !== [], 403);

        $deny = Role::query()->whereIn('name', $roles)->with('permissions:id,name')->get()
            ->flatMap(fn ($r) => $r->permissions->pluck('name'))->unique()
            ->contains(fn ($p) => ! $actor->can($p));
        abort_if($deny, 403, 'Aap khud se zyada adhikaar wala role nahi de sakte.');
    }
}
