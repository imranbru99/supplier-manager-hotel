<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0569_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->string('contact_name');
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0569_supply');
    }
};
