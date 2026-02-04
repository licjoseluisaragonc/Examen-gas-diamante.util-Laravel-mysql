<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Provider;

class Expense extends Model
{
    protected $fillable = [
        'provider_id',
        'amount',
        'concept',
        'date',
        'description'
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }
}
