<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use \App\Http\Controllers\Concerns\LimitsUserManagement;


    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Logged In User
        |--------------------------------------------------------------------------
        */
        $authUser = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Request Filters
        |--------------------------------------------------------------------------
        */
        $show       = $request->query('show');
        $search     = trim((string) $request->query('search', ''));
        $businessId = $request->query('business_id');

        /*
        |--------------------------------------------------------------------------
        | Base User Query
        |--------------------------------------------------------------------------
        */
        $baseQuery = User::query();

        /*
        |--------------------------------------------------------------------------
        | Active / Deleted Users
        |--------------------------------------------------------------------------
        */
        if ($show === 'deleted') {
            $baseQuery->onlyTrashed();
        }

        /*
        |--------------------------------------------------------------------------
        | Search Filter
        |--------------------------------------------------------------------------
        |
        | Search by:
        | - Name
        | - Email
        | - Phone
        |
        */
        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Super Admin / View All Users
        |--------------------------------------------------------------------------
        */
        if (
            $authUser->hasRole('super admin') ||
            $authUser->can('view all users')
        ) {

            /*
            |--------------------------------------------------------------------------
            | Business Filter
            |--------------------------------------------------------------------------
            */
            if (!empty($businessId)) {
                $baseQuery->whereHas('businesses', function ($query) use ($businessId) {
                    $query->where('businesses.id', $businessId);
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Load Businesses
            |--------------------------------------------------------------------------
            |
            | businesses       = actual business data
            | businesses_count = business count
            |
            */
            $baseQuery
                ->with([
                    'businesses' => function ($query) {
                        $query->select(
                            'businesses.id',
                            'businesses.name'
                        )->orderBy('businesses.name');
                    }
                ])
                ->withCount('businesses');

            /*
            |--------------------------------------------------------------------------
            | Users Pagination
            |--------------------------------------------------------------------------
            */
            $users = $baseQuery
                ->latest('id')
                ->paginate(15)
                ->withQueryString();

            /*
            |--------------------------------------------------------------------------
            | Businesses For Filter Dropdown
            |--------------------------------------------------------------------------
            */
            $allBusinesses = Business::query()
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return view('users.index', compact(
                'users',
                'allBusinesses',
                'businessId',
                'search',
                'show'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | Normal User - Find Active Business
        |--------------------------------------------------------------------------
        */
        $activeBusinessId = $authUser->current_business_id
            ?? session('active_business_id')
            ?? $authUser->businesses()->value('businesses.id');

        /*
        |--------------------------------------------------------------------------
        | Active Business Required
        |--------------------------------------------------------------------------
        */
        abort_if(
            !$activeBusinessId,
            403,
            'No business selected.'
        );

        /*
        |--------------------------------------------------------------------------
        | Only Users Of Active Business
        |--------------------------------------------------------------------------
        */
        $baseQuery->whereHas('businesses', function ($query) use ($activeBusinessId) {
            $query->where('businesses.id', $activeBusinessId);
        });

        /*
        |--------------------------------------------------------------------------
        | Load User Businesses
        |--------------------------------------------------------------------------
        */
        $baseQuery
            ->with([
                'businesses' => function ($query) {
                    $query->select(
                        'businesses.id',
                        'businesses.name'
                    )->orderBy('businesses.name');
                }
            ])
            ->withCount('businesses');

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */
        $users = $baseQuery
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Normal User Doesn't Need Business Filter List
        |--------------------------------------------------------------------------
        */
        $allBusinesses = collect();

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */
        return view('users.index', compact(
            'users',
            'allBusinesses',
            'businessId',
            'search',
            'show'
        ));
    }


    public function create(Request $request)
{
    $search = trim((string) $request->query('business_search', ''));

    $businesses = Business::query()
        ->select('id', 'name', 'slug', 'created_at')
        ->when(! $request->user()->isPlatformAdmin() && ! $request->user()->can('view all businesses'), fn ($q) => $q->whereIn('id', $request->user()->businesses()->pluck('businesses.id')))
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        })
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->paginate(10, ['*'], 'business_page')
        ->withQueryString();

    $roles = Role::orderBy('name')
            ->when(! $request->user()->isPlatformAdmin(), fn ($q) => $q->whereNotIn('name', [...User::PLATFORM_ROLES, 'admin']))
            ->get();

    return view('users.create', compact(
        'businesses',
        'roles',
        'search'
    ));
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'google_drive_folder_id' => ['nullable', 'unique:users,google_drive_folder_id'],
            'password' => ['required', 'confirmed', 'min:8'],
            'phone' => ['required', 'string', 'max:255', 'unique:users,phone'],

            'businesses'   => ['nullable', 'array'],
            'businesses.*' => ['integer', 'exists:businesses,id'],

            // dynamic spatie roles
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        abort_if(
            !$request->user()->hasRole('super admin', 'web')
                && User::rolesGrantBusinessUsage($data['roles'] ?? []),
            403
        );

        $this->guardRoles($request->user(), $data['roles'] ?? []);
        $data['businesses'] = $this->allowedBusinesses($request->user(), $data['businesses'] ?? []);
        if ($data['businesses'] === [] && ! $request->user()->isPlatformAdmin() && ! $request->user()->can('view all businesses')) {
            $data['businesses'] = array_filter([(int) $request->user()->current_business_id]);
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'google_drive_folder_id' => $data['google_drive_folder_id'] ?? null,
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'],
            ]);

            // businesses attach
            if (!empty($data['businesses'])) {
                $attach = [];
                foreach ($data['businesses'] as $bid) {
                    $attach[$bid] = [];
                }
                $user->businesses()->attach($attach);
            }

            // spatie roles assign
            if (!empty($data['roles'])) {
                $user->assignRole($data['roles']);
            }
        });

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    

    public function edit(Request $request, User $user)
    {
        $this->guardTarget($request->user(), $user);

        $search = trim((string) $request->query('business_search', ''));

        $businesses = Business::query()
            ->select('id', 'name', 'slug', 'created_at')
            ->when(! $request->user()->isPlatformAdmin() && ! $request->user()->can('view all businesses'), fn ($q) => $q->whereIn('id', $request->user()->businesses()->pluck('businesses.id')))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'business_page')
            ->withQueryString();

        $roles = Role::orderBy('name')
            ->when(! $request->user()->isPlatformAdmin(), fn ($q) => $q->whereNotIn('name', [...User::PLATFORM_ROLES, 'admin']))
            ->get();

        $selectedBusinesses = $user->businesses()
            ->pluck('businesses.id')
            ->toArray();

        $selectedRoles = $user->roles()
            ->pluck('name')
            ->toArray();

        return view('users.edit', compact(
            'user',
            'businesses',
            'roles',
            'selectedBusinesses',
            'selectedRoles',
            'search'
        ));
    }

    public function update(Request $request, User $user)
    {
        $this->guardTarget($request->user(), $user);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'google_drive_folder_id' => [
                'nullable',
                Rule::unique('users', 'google_drive_folder_id')->ignore($user->id)
            ],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'phone' => ['required', 'string', 'max:255', Rule::unique('users', 'phone')->ignore($user->id)],

            'businesses'   => ['nullable', 'array'],
            'businesses.*' => ['integer', 'exists:businesses,id'],

            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        abort_if(
            !$request->user()->hasRole('super admin', 'web')
                && (
                    $user->hasBusinessUsageAccess()
                    || User::rolesGrantBusinessUsage($data['roles'] ?? [])
                ),
            403
        );

        $actor    = $request->user();
        $sabAdmin = $actor->isPlatformAdmin() || $actor->can('view all businesses');
        $data['businesses'] = $this->allowedBusinesses($actor, $data['businesses'] ?? []);

        // Dukaandaar jo role nahi badal sakta ya jo dukaan uski nahi, unhe waise hi rehne do
        $nayeRole = array_values(array_diff($data['roles'] ?? [], $user->roles()->pluck('name')->all()));
        $this->guardRoles($actor, $nayeRole);
        if (! $sabAdmin) {
            $mine   = $actor->businesses()->pluck('businesses.id')->all();
            $others = $user->businesses()->whereNotIn('businesses.id', $mine)->pluck('businesses.id')->all();
            $data['businesses'] = array_values(array_unique([...$data['businesses'], ...$others, ...($actor->is($user) ? $mine : [])]));
        }

        DB::transaction(function () use ($data, $user) {
            $user->name  = $data['name'];
            $user->email = $data['email'];
            $user->google_drive_folder_id = $data['google_drive_folder_id'] ?? null;

            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->phone = $data['phone'];
            $user->save();

            // sync businesses
            $syncBusinesses = [];
            foreach (($data['businesses'] ?? []) as $bid) {
                $syncBusinesses[$bid] = [];
            }
            $user->businesses()->sync($syncBusinesses);

            // sync spatie roles
            $user->syncRoles($data['roles'] ?? []);
        });

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }
    public function destroy(User $user)
    {
        $this->guardTarget(auth()->user(), $user);

        DB::transaction(function () use ($user) {
            $businesses = $user->businesses()->get();

            foreach ($businesses as $business) {
                $otherUsersExist = $business->users()
                    ->where('users.id', '!=', $user->id)
                    ->exists();

                if (!$otherUsersExist && !$business->trashed()) {
                    $business->delete();
                }
            }

            $user->delete();
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }



    public function permissions(User $user){
        $this->guardTarget(auth()->user(), $user);

        $permissions = $user->permissions;
        return view('users.permissions', compact('permissions', 'user'));
    }

    public function permissionRemove(User $user, $permission){
        $this->guardTarget(auth()->user(), $user);

        if (is_string($permission)) {
            $permission = Permission::findByName($permission);
        }

        abort_if(
            $permission->name === User::BUSINESS_USAGE_PERMISSION
                && !auth()->user()->hasRole('super admin', 'web'),
            403
        );

        // remove permission
        $user->revokePermissionTo($permission);

        return back()->with([
            'success' => 'Permission removed successfully'
        ]);
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $this->guardTarget(auth()->user(), $user);
        $user->restore();

        return back()->with('success', 'User restored successfully.');
    }

    public function forceDelete($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();

        return back()->with('success', 'User permanently deleted.');
    }




    public function impersonate(User $user)
{
    $admin = auth()->user();

    abort_unless(
        $admin && ($admin->hasRole('super admin') || $admin->can('view all users')),
        403
    );

    return $this->startImpersonation($admin, $user);
}

public function impersonateBusiness(Business $selectedBusiness, User $user)
{
    $admin = auth()->user();

    abort_unless(
        $admin && $admin->hasAnyRole(['super admin', 'super_admin']),
        403
    );

    $firstUser = $selectedBusiness->loginUsers()->first();

    abort_unless(
        $firstUser?->is($user),
        403,
        'The linked user has changed. Refresh Business Stats and try again.'
    );

    return $this->startImpersonation($admin, $firstUser, $selectedBusiness);
}

private function startImpersonation(User $admin, User $user, ?Business $business = null)
{
    abort_if(session()->has('impersonator_id'), 403, 'Exit the current user first.');
    abort_if($admin->is($user), 403, 'You cannot impersonate yourself.');
    abort_if($user->trashed(), 403, 'Cannot impersonate a deleted user.');
    abort_if(
        $user->hasAnyRole(['super admin', 'super_admin', 'superadmin']),
        403,
        'Cannot impersonate a Super Admin.'
    );

    $activeBusinessId = $business?->id
        ?? $user->current_business_id
        ?? $user->businesses()->value('businesses.id');

    session([
        'impersonator_id' => $admin->id,
        'impersonator_name' => $admin->name,
        'previous_active_business_id' => session('active_business_id'),
        'impersonation_source' => $business ? 'business-stats' : 'users',
    ]);

    Auth::login($user);
    session()->regenerateToken();

    if ($activeBusinessId) {
        session(['active_business_id' => (int) $activeBusinessId]);
    } else {
        session()->forget('active_business_id');
    }

    return redirect()->route('dashboard')
        ->with('success', 'You are now logged in as ' . $user->name);
}

public function exitImpersonate()
{
    abort_unless(session()->has('impersonator_id'), 403);

    $admin = User::findOrFail(session('impersonator_id'));
    $previousBusinessId = session('previous_active_business_id');
    $returnRoute = session('impersonation_source') === 'business-stats'
        ? 'business-stats.index'
        : 'users.index';

    Auth::login($admin);
    session()->regenerateToken();

    if ($previousBusinessId) {
        session(['active_business_id' => $previousBusinessId]);
    } else {
        session()->forget('active_business_id');
    }

    session()->forget([
        'impersonator_id',
        'impersonator_name',
        'previous_active_business_id',
        'impersonation_source',
    ]);

    return redirect()->route($returnRoute)
        ->with('success', 'You are back to your admin account.');
}

}
