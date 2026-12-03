<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerParty extends Model
{
    protected $table = 'b0209_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'due_on', 'channel_name', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
