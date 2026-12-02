<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerCrew extends Model
{
    protected $table = 'b0113_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'skill_name', 'review_on', 'badge_code'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
