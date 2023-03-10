<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StructureField extends Model
{
    protected $table = 'structure_fields';
    protected $primaryKey = 'id';
    protected $fillable = [
        'key', 'type'
    ];
}
