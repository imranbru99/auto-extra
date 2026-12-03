<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraDiary extends Model
{
    protected $table = 'b0915_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'closed_flag', 'severity', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
