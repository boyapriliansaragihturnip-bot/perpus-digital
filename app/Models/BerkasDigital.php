<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerkasDigital extends Model
{
    protected $table = 'berkas_digital';

    // Matikan timestamps otomatis karena tabel berkas_digital tidak memiliki kolom updated_at
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}