<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraParty extends Model
{
    protected $table = 'b0915_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'account_note', 'owner_name', 'money_amount'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
