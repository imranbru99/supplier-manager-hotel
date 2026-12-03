<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelDiary extends Model
{
    protected $table = 'b0569_diary';

    protected $fillable = ['entry_title', 'location_name', 'follow_up_on', 'witness_name', 'minutes_spent', 'next_step'];

    protected $casts = ['follow_up_on' => 'date'];
}
