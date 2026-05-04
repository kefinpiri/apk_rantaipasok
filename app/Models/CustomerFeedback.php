<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedback extends Model
{
    protected $table = 'customer_feedbacks';
    protected $fillable = [
        'customer_id',
        'user_id',
        'sale_id',
        'type',
        'subject',
        'message',
        'priority',
        'status',
        'response',
        'responded_at'
    ];

    protected $casts = ['responded_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function getPriorityColorAttribute()
    {
        return match ($this->priority) {
            'high'   => 'red',
            'medium' => 'yellow',
            'low'    => 'green',
        };
    }
}
