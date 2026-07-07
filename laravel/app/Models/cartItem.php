<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    // A cart item belongs to one cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // A cart item belongs to one product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
