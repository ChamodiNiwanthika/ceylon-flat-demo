<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    use HasFactory;
    protected $primaryKey = 'flat_id';

    public function images()
    {
        return $this->hasMany(FlatImage::class, 'flat_id', 'flat_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'flat_id');
    }

    public function type()
    {
        return $this->belongsTo(FlatType::class, 'flat_type_id');
    }
}
