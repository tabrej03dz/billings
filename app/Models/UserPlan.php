<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPlan extends Model
{
    /** Column ENUM hai, par form aur purana code 0/1 bhejte hain. 0 par database error deta tha. */
    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = match (true) {
            in_array($value, ['active', 'inactive', 'trial'], true) => $value,
            (bool) $value => 'active',
            default => 'inactive',
        };
    }

    public function isRunning(): bool
    {
        return in_array($this->status, ['active', 'trial'], true);
    }

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'expiry_date' => 'date',
        // 'status' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
