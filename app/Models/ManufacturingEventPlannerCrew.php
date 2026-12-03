<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingEventPlannerCrew extends Model
{
    protected $table = 'b0209_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'active_crew', 'skill_name', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
