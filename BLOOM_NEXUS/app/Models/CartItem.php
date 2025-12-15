<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'options',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'options' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getTotalAttribute()
    {
        return $this->product->current_price * $this->quantity;
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeWithProduct($query)
    {
        return $query->with(['product' => function($q) {
            $q->select(['id', 'name', 'price', 'sale_price', 'image', 'stock_quantity']);
        }]);
    }
}
