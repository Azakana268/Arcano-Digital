<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarotReadingCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'tarot_reading_id',
        'tarot_card_id',
        'card_index',
        'position',
        'meaning_snapshot',
        'image_path_snapshot',
    ];

    public function reading(): BelongsTo
    {
        return $this->belongsTo(TarotReading::class, 'tarot_reading_id');
    }

    public function tarotCard(): BelongsTo
    {
        return $this->belongsTo(TarotCard::class);
    }
}
