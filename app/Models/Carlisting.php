<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carlisting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * If your table is named 'carlistings' (Laravel default), you can omit this line.
     * If your table is named something else (e.g., 'cars'), uncomment and change the value.
     *
     * @var string
     */
    // protected $table = 'carlistings'; 

    /**
     * The attributes that are mass assignable.
     *
     * These fields are derived from the usage in your Blade file.
     * You should update this list to include all columns in your 'carlistings' table.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'carpic',       // Used for $data->carpic
        'carname',      // Used for $data->carname
        'carprice',     // Used for $data->carprice
        'carseats',     // Used for $data->carseats
        'carmodel',     // Used for $data->carmodel
        'posttype',     // Used for $data->posttype
        'location',     // Used for $data->location
        // Add all other columns here (e.g., 'description', 'user_id', etc.)
    ];

    /**
     * The attributes that should be cast to native types.
     * * You should define casts for date, datetime, and boolean columns here.
     *
     * @var array
     */
    protected $casts = [
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    // You can define relationships here if needed (e.g., a Carlisting belongs to a User)
    /*
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    */
}