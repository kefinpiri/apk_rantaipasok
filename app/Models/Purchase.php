<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Purchase extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'po_number',
        'supplier_id',
        'warehouse_id',
        'user_id',
        'purchase_date',
        'expected_date',
        'status',
        'subtotal',
        'discount',
        'tax',
        'total',
        'notes'
    ];

    protected $casts = ['purchase_date' => 'date', 'expected_date' => 'date'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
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
        return $this->hasMany(PurchaseItem::class);
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'draft'     => 'gray',
            'ordered'   => 'blue',
            'received'  => 'green',
            'cancelled' => 'red',
        };
    }
}
