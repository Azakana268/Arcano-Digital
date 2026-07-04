<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarotReading extends Model
{
    use HasFactory;

    protected $fillable = ['question', 'deck_name', 'ai_interpretation'];

    public function cards(): HasMany
    {
        return $this->hasMany(TarotReadingCard::class)->orderBy('card_index');
    }
}
