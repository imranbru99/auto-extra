<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraCrew extends Model
{
    protected $table = 'b0915_crew';

    protected $fillable = ['badge_code', 'crew_note', 'emergency_name', 'language_name', 'hours_week', 'overtime_ok'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
