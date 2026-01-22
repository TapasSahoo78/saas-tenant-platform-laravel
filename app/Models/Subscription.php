<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'organization_id',
        'plan_id',
        'starts_at',
        'ends_at',
        'is_active'
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
