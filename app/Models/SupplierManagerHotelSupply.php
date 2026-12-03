<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelSupply extends Model
{
    protected $table = 'b0569_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'contact_name', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = [];
}
