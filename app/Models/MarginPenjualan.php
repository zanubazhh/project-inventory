<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarginPenjualan extends Model
{
    protected $table = 'margin_penjualan';
    protected $primaryKey = 'idmargin_penjualan';
    protected $fillable = [
        'persen',
        'status',
        'iduser',
    ];
    public $timestamps = true;
}
