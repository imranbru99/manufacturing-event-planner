<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerRecord extends Model
{
    protected $table = 'b0209_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'opened_on', 'priority_band', 'renewal_on'];

    protected $casts = ['opened_on' => 'date', 'renewal_on' => 'date'];
}
