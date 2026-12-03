<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationDiary extends Model
{
    protected $table = 'b0352_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'closed_flag', 'entry_body', 'severity', 'witness_name'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
