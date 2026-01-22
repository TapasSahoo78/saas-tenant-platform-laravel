<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class TenantUser extends Authenticatable
{
    protected $fillable = ['tenant_id','name','email','password'];

    protected $hidden = ['password'];
}
