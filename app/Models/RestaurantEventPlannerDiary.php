<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerDiary extends Model
{
    protected $table = 'b0113_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'entry_body', 'minutes_spent', 'cost_impact'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
