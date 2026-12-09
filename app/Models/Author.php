<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use SoftDeletes;

    protected $table = 'authors';

    protected $fillable = [
        'nama_penulis',
        'email',
        'no_telepon',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_authors', 'author_id', 'book_id')
                    ->withTimestamps();
    }

    public function getLabelLengkapAttribute(): string
    {
        $pembeda = $this->email ?: $this->no_telepon;

        return $pembeda
            ? "{$this->nama_penulis} ({$pembeda})"
            : $this->nama_penulis;
    }
}