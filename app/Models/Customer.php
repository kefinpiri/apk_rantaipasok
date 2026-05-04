<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{

    use SoftDeletes;
    protected $fillable = ['name', 'code', 'email', 'phone', 'address', 'city', 'type', 'credit_limit', 'status', 'notes'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function feedbacks()
    {
        return $this->hasMany(CustomerFeedback::class);
    }

    public function getTotalSalesAttribute()
    {
        return $this->sales()->where('status', '!=', 'cancelled')->sum('total');
    }

    public function getLastTransactionAttribute()
    {
        return $this->sales()->latest('sale_date')->first();
    }
}
