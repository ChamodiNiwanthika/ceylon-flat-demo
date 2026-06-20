<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmenityBooking extends Model
{
    use HasFactory;
    protected $primaryKey = 'amenity_booking_id';

    public function amenityBookingType()
    {
        return $this->belongsTo(AmenityBookingType::class, 'amenity_booking_type_id');
    }

    public function amenity()
    {
        return $this->belongsTo(Amenity::class, 'amenity_id');
    }
}
