<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationRecord extends Model
{
    protected $table = 'b0352_record';

    protected $fillable = ['pay_period', 'worker_name', 'gross_pay', 'paid_on', 'pay_note', 'handler_name'];

    protected $casts = ['gross_pay' => 'decimal:2', 'paid_on' => 'date'];
}
