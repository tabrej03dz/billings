<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menu chhupa dene se page band nahi hota, link likh kar koi bhi khol sakta tha.
 * Yahan har admin page ka wahi permission check hota hai jo sidebar menu me laga hai,
 * aur ek dukaan doosri dukaan ka record nahi chhoo sakti.
 */
class PageAccess
{
    /** Sirf super admin */
    private const SUPER = [
        'roles.store', 'roles.destroy', 'roles.assign', 'roles.permissions.sync',
        'permissions.store', 'permissions.assign', 'permissions.destroy', 'permissions.edit', 'permissions.update', 'permissions.create',
        'users.force', 'users.permission.remove',
        'recycle.*.forceDelete', 'recycle.bulkForceDelete', 'recycle.empty',
    ];

    /** Route ka naam => permission (sidebar.blade.php ke hisaab se) */
    private const PERMISSION = [
        'onboarding-registrations.*' => 'show onboarding registration',
        'recycle.*'                  => 'show recycle bin',
        'user-plans.*'               => 'show user plan',
        'roles.*'                    => 'show roles',
        'permissions.*'              => 'show permissions',
        'banner-sliders.*'           => 'show banner sliders',
        'business-types.*'           => 'show business types',
        'bill-requests.*'            => 'show bill requests',
        'demo-requests.*'            => 'show demo requests',
        'bill-templates.*'           => 'show bill templates',
        'plans.*'                    => 'show plan',
        'businesses.create'          => 'view all businesses',
        'businesses.store'           => 'view all businesses',
        'businesses.edit'            => 'view all businesses',
        'businesses.update'          => 'view all businesses',
        'businesses.delete'          => 'view all businesses',
        'businesses.users.search'    => 'view all businesses',
        'users.index'                => 'show users',
        'users.create'               => 'create user',
        'users.store'                => 'create user',
        'users.edit'                 => 'edit user',
        'users.update'               => 'edit user',
        'users.permissions'          => 'edit user',
        'users.destroy'              => 'delete user',
        'users.restore'              => 'delete user',
    ];

    /** Ye customer ya website ke liye khule hain */
    private const OPEN = [
        'demo-requests.save', 'plans.payment', 'plans.payment.order', 'plans.payment.success',
        'bill-templates.choose', 'bill-templates.saveChosen', 'bill-templates.customize',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $user  = $request->user();

        if ($route && ! $route->named(...self::OPEN)) {
            if ($route->named(...self::SUPER)) {
                if (! $user) {
                    return redirect()->guest(route('login'));
                }
                abort_unless($user->isPlatformAdmin(), 403);
            } elseif ($permission = $this->permissionFor($route)) {
                if (! $user) {
                    return redirect()->guest(route('login'));
                }
                // Dukaandaar apni dukaan "Business profile" se badalta hai, admin wale form se nahi
                if ($route->named('businesses.create', 'businesses.edit') && ! $user->isPlatformAdmin() && ! $user->can($permission)) {
                    return redirect()->route('business-profile.index');
                }
                abort_unless($user->isPlatformAdmin() || $user->can($permission), 403);
            }
        }

        if ($user && $route && ! $user->isPlatformAdmin()) {
            foreach ($route->parameters() as $value) {
                if ($value instanceof Model && ! $value instanceof User && ! $value instanceof Business) {
                    abort_unless($this->owns($user, $value), 404);
                }
            }
        }

        return $next($request);
    }

    private function permissionFor($route): ?string
    {
        foreach (self::PERMISSION as $pattern => $permission) {
            if ($route->named($pattern)) {
                return $permission;
            }
        }

        return null;
    }

    private function owns(User $user, Model $record): bool
    {
        $data = $record->getAttributes();

        if (! empty($data['business_id'])) {
            return $user->can('view all businesses')
                || $user->businesses()->where('businesses.id', $data['business_id'])->exists()
                || $user->caBusinesses()->where('businesses.id', $data['business_id'])->wherePivot('is_active', true)->exists();
        }

        if (array_key_exists('user_id', $data) && $data['user_id']) {
            return (int) $data['user_id'] === (int) $user->id
                || $user->can('view all users')
                || $user->sharesBusinessWith((int) $data['user_id']);
        }

        return true;
    }
}
