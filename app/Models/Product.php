<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
    'category_id',
    'code',
    'name',
    'price',
    'stock',
    'image',
    'unit'
];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusAttribute(): string
    {
        return match (true) {
            $this->stock === 0 => 'Habis',
            $this->stock <= config('pos.low_stock') => 'Menipis',
            default => 'Aman',
        };
    }

    protected $casts = ['stock' => 'integer'];
}
