<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $table = 'satuan';

    protected $primaryKey = 'idsatuan';

    protected $fillable = [
        'nama_satuan',
        'status',
    ];

    public $timestamps = false;
}
