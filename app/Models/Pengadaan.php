<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';

    protected $primaryKey = 'idpengadaan';

    public $timestamps = false;

    protected $fillable = [
        'user_iduser',
        'status',
        'vendor_idvendor',
        'subtotal_nilai',
        'total_nilai',
    ];
}
