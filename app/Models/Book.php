<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $table = 'books';

    protected $fillable = [
        'publisher_id',
        'title',
        'isbn',
        'publication_year',
        'description',
        'jumlah_halaman',
        'cover_image',
        'bahasa',
        'edisi',
        'harga',
        'total_stok',
        'stok_tersedia',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id')->withTrashed();
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors', 'book_id', 'author_id')
                    ->withTimestamps();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_categories', 'book_id', 'category_id')
                    ->withTimestamps();
    }

    public function berkasDigital()
    {
        return $this->hasMany(BerkasDigital::class, 'book_id');
    }

    public function exemplars()
    {
        return $this->hasMany(ExemplarBook::class, 'book_id');
    }
}