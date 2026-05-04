<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'user_id',
        'type',
        'quantity',
        'qty_before',
        'qty_after',
        'reference',
        'notes',
        'movement_date'
    ];

    protected $casts = ['movement_date' => 'datetime'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeColorAttribute()
    {
        return match ($this->type) {
            'in', 'transfer_in'  => 'green',
            'out', 'transfer_out' => 'red',
            'adjustment'         => 'yellow',
            default              => 'gray',
        };
    }
}
