<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tblbooking', function (Blueprint $table) {
            $table->id();
            $table->string('userEmail');
            $table->integer('VehicleID');
            $table->dateTime('FromDate');
            $table->dateTime('ToDate');
            $table->string('message');
            $table->string('Status');
            $table->timestamp('PostingDate')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tblbooking');
    }
};
