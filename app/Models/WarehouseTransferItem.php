<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseTransferItem extends Model
{
    protected $fillable = ['warehouse_transfer_id', 'product_id', 'quantity'];

    public function transfer()
    {
        return $this->belongsTo(WarehouseTransfer::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
