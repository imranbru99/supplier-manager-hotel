<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0569_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('folio_no');
            $table->unsignedInteger('nights')->default(0);
            $table->date('due_on')->nullable();
            $table->unsignedInteger('quantity_count')->default(0);
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0569_party');
    }
};
