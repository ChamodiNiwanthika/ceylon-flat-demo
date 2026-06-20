<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    use HasFactory;
    protected $primaryKey = 'amenity_id';

    public function amenityBookings()
    {
        return $this->hasMany(AmenityBooking::class, 'amenity_id');
    }
}
