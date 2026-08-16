<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = ['name', 'location', 'price', 'daily_quota'];

    public function transactions(): HasMany
    {
        return $this->hasMany(TicketTransaction::class);
    }
}