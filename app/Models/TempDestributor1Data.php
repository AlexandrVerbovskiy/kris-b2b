<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempDestributor1Data  extends Model
{
    protected $table = 'temp_destributor1_data';
    protected $primaryKey = 'id';
    protected $fillable = [
        'table_key', 'tab_key', 'user_name',
        'SKU', 'Ingram Stock', 'Ingram Incoming Stock'
    ];
}
