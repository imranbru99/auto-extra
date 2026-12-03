<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraCash extends Model
{
    protected $table = 'b0915_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'tax_amount', 'chase_on', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
