<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = ['amount', 'notes', 'client_id'];

    public function client():BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    
}
