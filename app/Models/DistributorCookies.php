<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorCookies extends Model
{
    protected $table = 'distributor_cookies';
    protected $primaryKey = 'id';
    protected $fillable = [
        'distributor',
        'cookies',
        'error'
    ];
}
