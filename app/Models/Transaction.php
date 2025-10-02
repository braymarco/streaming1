<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'amount',
        'type',
        'transactionable_id',
        'transactionable_type',
    ];

    public function transactionable()
    {
        return $this->morphTo();
    }
}
