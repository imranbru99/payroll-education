<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEducationSupply extends Model
{
    protected $table = 'b0352_supply';

    protected $fillable = ['tax_number', 'currency_code', 'pack_qty', 'last_cost', 'next_delivery', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
