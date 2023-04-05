<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorName extends Model
{
    protected $table = 'distributors_names';
    protected $primaryKey = 'id';
    protected $fillable = [
        'distributor',
        'name'
    ];
}
