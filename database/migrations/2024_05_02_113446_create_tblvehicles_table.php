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
        Schema::create('tblvehicles', function (Blueprint $table) {
            $table->id();
            $table->string('VehiclesTitle');
            $table->integer('VehiclesBrand');
            $table->longtext('VehiclesOverview');
            $table->float('PricePerDay');
            $table->string('FuelType');
            $table->integer('ModelYear');
            $table->integer('SeatingCapacity');
            $table->string('Vimage1');
            $table->string('Vimage2');
            $table->string('Vimage3');
            $table->string('Vimage4');
            $table->string('Vimage5');
            $table->integer('AirConditioner');
            $table->integer('PowerDoorLocks');
            $table->integer('AntiLockBrakingSystem');
            $table->integer('BreakAssist');
            $table->integer('PowerSteering');
            $table->integer('DriverAirbag');
            $table->integer('PassengerAirbag');
            $table->integer('PowerWindows');
            $table->integer('CDPlayer');
            $table->integer('CentralLocking');
            $table->integer('CrashSensor');
            $table->integer('LeatherSeats');
            $table->timestamp('RegDate');
            $table->timestamp('UpdationDate')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tblvehicles');
    }
};
