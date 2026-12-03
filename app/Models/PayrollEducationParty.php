<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationParty extends Model
{
    protected $table = 'b0352_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'open_balance', 'external_ref'];

    protected $casts = ['enrolled_on' => 'date', 'open_balance' => 'decimal:2'];
}
