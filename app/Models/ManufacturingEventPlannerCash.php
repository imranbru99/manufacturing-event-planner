<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerCash extends Model
{
    protected $table = 'b0209_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'paid_amount', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
