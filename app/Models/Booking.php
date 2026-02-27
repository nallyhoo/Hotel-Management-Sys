<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'adults',
        'children',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'room_type',
        'total_cost',
        'status',
    ];
}
