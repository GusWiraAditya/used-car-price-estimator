<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'predicted_price' => 'integer',
        'max_buy_price' => 'integer',
        'repair_cost' => 'integer',
        'seller_offer_price' => 'integer',
        'margin_target' => 'integer',
        'year' => 'integer',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
