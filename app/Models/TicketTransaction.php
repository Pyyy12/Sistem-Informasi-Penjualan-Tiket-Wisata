<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketTransaction extends Model
{
    protected $fillable = [
        'invoice_code',
        'destination_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'visit_date',
        'quantity',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}