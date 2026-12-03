<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerSupply extends Model
{
    protected $table = 'b0209_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'min_order', 'quality_ok', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
