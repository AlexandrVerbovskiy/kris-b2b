<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Relation  extends Model
{
    protected $table = 'relations';
    protected $primaryKey = 'id';
    protected $fillable = [
        'db_key',
        'file_key',
        'file_type'
    ];
}
