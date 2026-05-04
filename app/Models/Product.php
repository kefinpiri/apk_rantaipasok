<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'barcode',
        'description',
        'unit',
        'buy_price',
        'sell_price',
        'min_stock',
        'image',
        'is_active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getTotalStockAttribute()
    {
        return $this->stocks()->sum('quantity');
    }

    public function getStockInWarehouse($warehouseId)
    {
        return $this->stocks()->where('warehouse_id', $warehouseId)->value('quantity') ?? 0;
    }

    public function isLowStock()
    {
        return $this->total_stock <= $this->min_stock;
    }
}
