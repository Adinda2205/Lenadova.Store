<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'transaction_date',
        'customer_name',
        'category',
        'quantity',
        'unit',
        'base_price',
        'revision_fee',
        'total',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'quantity' => 'integer',
            'base_price' => 'integer',
            'revision_fee' => 'integer',
            'total' => 'integer',
        ];
    }
}
