<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'currency',
        'status',
        'flat_id',
        'tenant_id',
        'lease_application_id',
        'payment_type_id',
        'payment_year',
        'payment_month'
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class, 'flat_id');
    }


    public function payment_type()
    {
        return $this->belongsTo(paymentType::class, 'payment_type_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class, 'payment_type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
