<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exhibition extends Model
{
    protected $fillable = ['title', 'description', 'date', 'museum_id'];

    // 'date' stulpelis automatiškai konvertuojamas į Carbon objektą,
    // todėl vaizde galime rašyti $exhibition->date->format('Y-m-d')
    protected $casts = [
        'date' => 'date',
    ];

    public function museum(): BelongsTo
    {
        return $this->belongsTo(Museum::class);
    }
}
