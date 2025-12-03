<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'tblbooking';

    protected $fillable = [
        'userEmail', 'VehicleId', 'FromDate', 'ToDate', 'message', 'Status', 'PostingDate'
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'userEmail', 'EmailId');
    }

    public function vehicle()
    {
        return $this->belongsTo('App\Models\Vehicle', 'VehicleId', 'id');
    }

    public function confirmBooking()
    {
        $this->Status = 1;
        $this->save();
    }

    public function cancelBooking()
    {
        $this->Status = 2;
        $this->save();
    }
}