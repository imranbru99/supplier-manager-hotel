<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelParty extends Model
{
    protected $table = 'b0569_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'due_on', 'quantity_count', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
