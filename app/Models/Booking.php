<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = ['breed_id', 'city', 'phone', 'status'];

    public function breed(): BelongsTo
    {
        return $this->belongsTo(Breed::class);
    }
}
