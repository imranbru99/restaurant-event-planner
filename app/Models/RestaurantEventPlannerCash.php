<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerCash extends Model
{
    protected $table = 'b0113_cash';

    protected $fillable = ['money_title', 'due_on', 'money_state', 'receipt_sent', 'currency_code', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
