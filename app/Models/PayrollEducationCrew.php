<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationCrew extends Model
{
    protected $table = 'b0352_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'skill_name', 'emergency_name', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
