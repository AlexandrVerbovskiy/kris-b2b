<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorStatus extends Model
{
    protected $table = 'statuses_distributors';
    protected $primaryKey = 'id';
    protected $fillable = [
        'distributor',
        'status'
    ];
}
