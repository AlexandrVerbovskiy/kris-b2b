<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorJob extends Model
{
    protected $table = 'distributors_jobs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'distributor',
        'sku_id',
        'user_name',
        'tab_key',
        'table_key',
        'table_name',
        'api_key',
        'body',
        'last'
    ];
}
