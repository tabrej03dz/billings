<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasRoles;
    use HasApiTokens, SoftDeletes;

    use HasRoles {
    syncPermissions as private syncSpatiePermissions;
}

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'otp',
        'otp_expires_at',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'phone_verified_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }


    public const BUSINESS_USAGE_PERMISSION = 'view business usage';

    /** Project me super admin teen tarah se likha hua hai, teeno ek hi maane jaate hain. */
    public const PLATFORM_ROLES = ['super admin', 'super_admin', 'superadmin'];

    public function isPlatformAdmin(): bool
    {
        return $this->hasAnyRole(self::PLATFORM_ROLES);
    }

    public function sharesBusinessWith(int $userId): bool
    {
        return $this->businesses()
            ->whereHas('users', fn ($q) => $q->where('users.id', $userId))
            ->exists();
    }

    public function hasBusinessUsageAccess(): bool
    {
        return $this->hasRole('super admin', 'web')
            || $this->checkPermissionTo(self::BUSINESS_USAGE_PERMISSION, 'web');
    }

    public static function rolesGrantBusinessUsage(array $roles): bool
    {
        if ($roles === []) {
            return false;
        }

        return Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $roles)
            ->where(function ($query) {
                $query->where('name', 'super admin')
                    ->orWhereHas('permissions', function ($permissions) {
                        $permissions->where('name', self::BUSINESS_USAGE_PERMISSION)
                            ->where('guard_name', 'web');
                    });
            })
            ->exists();
    }

    public function syncPermissions(...$permissions)
    {
        $reportPermissionId = Permission::query()
            ->where('name', self::BUSINESS_USAGE_PERMISSION)
            ->where('guard_name', 'web')
            ->value('id');

        if (!$this->exists || $reportPermissionId === null) {
            return $this->syncSpatiePermissions(...$permissions);
        }

        return $this->getConnection()->transaction(function () use ($permissions, $reportPermissionId) {
            $permissionKey = config('permission.column_names.permission_pivot_key')
                ?? 'permission_id';

            $this->permissions()
                ->wherePivot($permissionKey, '!=', $reportPermissionId)
                ->detach();

            $this->unsetRelation('permissions');

            return $this->givePermissionTo(...$permissions);
        });
    }


    public function onboardingRegistration()
    {
        return $this->hasOne(OnboardingRegistration::class);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function business(){
        return $this->belongsTo(Business::class);
    }

    public function businesses()
    {
        return $this->belongsToMany(\App\Models\Business::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Businesses that assigned this user as their CA.
     */
    public function caBusinesses()
    {
        return $this->belongsToMany(Business::class, 'business_ca_assignments', 'user_id', 'business_id')
            ->withPivot(['is_active', 'assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    public function caAssignments()
    {
        return $this->hasMany(BusinessCaAssignment::class, 'user_id');
    }

    public function api(){
        return $this->hasOne(ApiKey::class, 'user_id');
    }

    public function userPlans()
    {
        return $this->hasMany(UserPlan::class);
    }

    public function activePlan()
    {
        return $this->hasOne(UserPlan::class)
            ->whereIn('status', ['active', 'trial'])
            ->whereDate('start_date', '<=', now())
            ->whereDate('expiry_date', '>=', now())
            ->latestOfMany();
    }

    public function activities()
    {
        return $this->hasMany(UserActivity::class);
    }
}