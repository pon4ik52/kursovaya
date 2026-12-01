<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BreedServicePrice extends Model
{
    protected $fillable = ['breed_id', 'service_id', 'groomer_level', 'price'];

    protected $casts = ['price' => 'decimal:2'];

    public function breed(): BelongsTo
    {
        return $this->belongsTo(Breed::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
