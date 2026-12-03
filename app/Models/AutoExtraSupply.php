<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoExtraSupply extends Model
{
    protected $table = 'b0915_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'pack_qty', 'min_order', 'quality_ok'];

    protected $casts = ['quality_ok' => 'boolean'];
}
