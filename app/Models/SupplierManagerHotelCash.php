<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerHotelCash extends Model
{
    protected $table = 'b0569_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'paid_amount', 'receipt_sent', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
