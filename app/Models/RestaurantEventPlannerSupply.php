<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerSupply extends Model
{
    protected $table = 'b0113_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'preferred', 'contact_name', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
