<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmenityBookingType extends Model
{
    use HasFactory;
    protected $primaryKey = 'amenity_booking_type_id';

    public function amenityBookings()
    {
        return $this->hasMany(AmenityBooking::class, 'amenity_booking_type_id');
    }
}
