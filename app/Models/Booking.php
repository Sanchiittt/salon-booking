<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'service_id',
        'date',
        'time'
    ];

    public function service()
{
    return $this->belongsTo(Service::class);
}
}