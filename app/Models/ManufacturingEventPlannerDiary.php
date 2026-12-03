<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerDiary extends Model
{
    protected $table = 'b0209_diary';

    protected $fillable = ['owner_name', 'witness_name', 'minutes_spent', 'public_flag', 'next_step', 'happened_on'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
