<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelCrew extends Model
{
    protected $table = 'b0569_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hours_week', 'station_name', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
