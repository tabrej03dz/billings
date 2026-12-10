<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class Plan extends Model
{
    protected $guarded = [
        'id',
    ];

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'plan_permissions',
            'plan_id',
            'permission_id'
        )
            ->where('permissions.name', '!=', User::BUSINESS_USAGE_PERMISSION)
            ->withTimestamps();
    }

    public function userPlans()
    {
        return $this->hasMany(UserPlan::class);
    }

    public function planFeatures()
    {
        return $this->hasMany(PlanFeature::class)->orderBy('sort_order');
    }
}
