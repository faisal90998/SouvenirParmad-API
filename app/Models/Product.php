<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    /**
     * Daftar kategori beserta ikon Bootstrap Icons-nya.
     */
    public const CATEGORIES = [
        'Pakaian' => 'bi-bag',
        'Aksesoris' => 'bi-watch',
        'Alat Tulis' => 'bi-pencil',
        'Drinkware' => 'bi-cup-hot',
    ];

    /**
     * Batas stok yang dianggap menipis.
     */
    public const LOW_STOCK = 5;
    protected $fillable = [
    'name',
    'slug',
    'category',
    'price',
    'stock',
    'description',
    'is_featured',
];

    // CATATAN KELAS: $fillable sengaja belum diisi.
    // Pada bagian Create, mahasiswa akan menemui MassAssignmentException
    // lalu memperbaikinya di sini.

    /**
     * Inisial nama produk (dipakai pada thumbnail), misalnya "Jaket Almamater" => "JA".
     */
    protected function initials(): Attribute
    {
        return Attribute::get(
            fn () => Str::upper(
                collect(explode(' ', $this->name))
                    ->take(2)
                    ->map(fn ($word) => Str::substr($word, 0, 1))
                    ->implode('')
            )
        );
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= self::LOW_STOCK;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }
}
