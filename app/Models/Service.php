<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function breeds(): BelongsToMany
    {
        return $this->belongsToMany(Breed::class)->withPivot('price')->withTimestamps();
    }

    public function prices(): HasMany
    {
        return $this->hasMany(BreedServicePrice::class);
    }
}
