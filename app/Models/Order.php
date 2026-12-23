<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'customer_name', 'customer_phone',
        'quantity', 'status', 'stock_deducted', 'notes', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'stock_deducted' => 'boolean',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
