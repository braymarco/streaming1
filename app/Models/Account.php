<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'email',
        'password',
        'billing_date',
        'provider_id',
        'notes',
        'is_hidden',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
}
