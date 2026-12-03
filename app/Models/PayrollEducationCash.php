<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationCash extends Model
{
    protected $table = 'b0352_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'issued_on', 'method_name', 'chase_on'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'chase_on' => 'date'];
}
