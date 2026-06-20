<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackRating extends Model
{
    use HasFactory;
    protected $primaryKey = 'feedback_id';

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id', 'maintenance_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
