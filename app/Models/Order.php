<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'total', 'status', 'delivery_address', 'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending'    => 'Ожидает',
            'processing' => 'В обработке',
            'shipped'    => 'Отправлен',
            'completed'  => 'Выполнен',
            'cancelled'  => 'Отменён',
            default      => $this->status,
        };
    }

    public function getStatusClassAttribute()
    {
        return match($this->status) {
            'pending'    => 'warning',
            'processing' => 'info',
            'shipped'    => 'primary',
            'completed'  => 'success',
            'cancelled'  => 'danger',
            default      => 'secondary',
        };
    }
}
