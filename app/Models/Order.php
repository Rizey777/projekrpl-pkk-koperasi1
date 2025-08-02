<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_class',
        'contact',
        'total_price',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function product()
{
    return $this->belongsTo(Product::class); // atau Barang::class, kalau nama model kamu "Barang"
}


public function getFormattedIdAttribute()
{
    $date = now()->format('Ymd');
    $random = strtoupper(substr(md5($this->id . $this->created_at), 0, 6));
    return "BK-$date-$random";
}

}


