<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    protected $table = 'tblvehicles';
    protected $fillable = ['VehiclesTitle', 'VehiclesBrand', 'VehiclesOverview', 'PricePerDay', 'FuelType', 'ModelYear', 'SeatingCapacity', 'Vimage1', 'Vimage2', 'Vimage3', 'Vimage4', 'Vimage5', 'AirConditioner', 'PowerDoorLocks', 'AntiLockBrakingSystem', 'BrakeAssist', 'PowerSteering', 'DriverAirbag', 'PassengerAirbag', 'PowerWindows', 'CDPlayer', 'CentralLocking', 'CrashSensor', 'LeatherSeats'];
}