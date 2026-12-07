<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Denda extends Model
{
    use SoftDeletes;

    protected $table = 'denda';

    protected $fillable = [
        'detail_pengembalian_id',
        'jenis_denda',
        'jumlah_denda',
        'jumlah_dibayar',
        'status_pembayaran',
    ];

    public function detailPengembalian()
    {
        return $this->belongsTo(DetailPengembalian::class, 'detail_pengembalian_id');
    }
}