<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelRecord extends Model
{
    protected $table = 'b0569_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'due_on', 'balance_due', 'condition_note'];

    protected $casts = ['checked_in' => 'boolean', 'due_on' => 'date', 'balance_due' => 'decimal:2'];
}
