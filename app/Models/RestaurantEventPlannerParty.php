<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerParty extends Model
{
    protected $table = 'b0113_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'opened_on', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
