<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    public static function getRegisteredUsersCount()
    {
        return DB::table('tblusers')->count();
    }

    public static function getTotalVehiclesCount()
    {
        return DB::table('tblvehicles')->count();
    }

    public static function getTotalBookingsCount()
    {
        return DB::table('tblbooking')->count();
    }

    public static function getListedBrandsCount()
    {
        return DB::table('tblbrands')->count();
    }

    public static function getSubscribersCount()
    {
        return DB::table('tblsubscribers')->count();
    }

    public static function getQueriesCount()
    {
        return DB::table('tblcontactusquery')->count();
    }

    public static function getTestimonialsCount()
    {
        return DB::table('tbltestimonial')->count();
    }
}