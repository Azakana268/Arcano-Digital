<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarotCard extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'arcana', 'meaning', 'image_path'];

    public function readingCards(): HasMany
    {
        return $this->hasMany(TarotReadingCard::class);
    }
}
