<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaseApplication extends Model
{
    use HasFactory;

    protected $primaryKey = 'lease_application_id';

    public function user()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function flat()
    {
        return $this->belongsTo(flat::class, 'flat_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
