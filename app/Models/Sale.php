<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    public function saleItems()
    {
        return $this->hasMany(\App\Models\SaleItem::class);
    }
    use SoftDeletes;
    protected $fillable = [
        'so_number',
        'customer_id',
        'warehouse_id',
        'user_id',
        'sale_date',
        'status',
        'payment_status',
        'subtotal',
        'discount',
        'tax',
        'total',
        'paid_amount',
        'notes'
    ];

    protected $casts = ['sale_date' => 'date'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
    public function feedbacks()
    {
        return $this->hasMany(CustomerFeedback::class);
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'draft'     => 'gray',
            'confirmed' => 'blue',
            'delivered' => 'green',
            'cancelled' => 'red',
        };
    }
}
