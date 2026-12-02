<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantEventPlannerRecord extends Model
{
    protected $table = 'b0113_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'channel_name', 'window_end', 'condition_note'];

    protected $casts = ['window_end' => 'datetime'];
}
