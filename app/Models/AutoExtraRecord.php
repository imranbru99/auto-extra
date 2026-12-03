<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraRecord extends Model
{
    protected $table = 'b0915_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'channel_name', 'money_amount', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
