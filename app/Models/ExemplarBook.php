<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExemplarBook extends Model
{
    use SoftDeletes;

    protected $table = 'exemplar_book';

    public const CONDITIONS = ['Baik', 'Rusak', 'Hilang'];

    public const STATUSES = ['available', 'borrowed', 'maintenance', 'lost'];

    protected $fillable = [
        'book_id',
        'rak_id',
        'copy_code',
        'status',
        'book_condition',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id')->withTrashed();
    }

    public function rak()
    {
        return $this->belongsTo(RakBook::class, 'rak_id')->withTrashed();
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'exemplar_id');
    }

    public function detailPengembalian()
    {
        return $this->hasMany(DetailPengembalian::class, 'exemplar_id');
    }
}