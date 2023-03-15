<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempDestributor1RagicData  extends Model
{
    protected $table = 'temp_destributor1_ragic_data';
    protected $primaryKey = 'id';
    protected $fillable = [
        '_ragicId', 'SKU', 'Ingram Stock', 'Ingram Incoming Stock'
    ];
}
