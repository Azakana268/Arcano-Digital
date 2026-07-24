<?php

namespace App\Services;

use App\Models\TarotCard;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TarotDeckAssetService
{
    private const DEFAULT_DECK = 'mazo_placeholder';

    private const EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp', 'svg'];

    public function decks(): array
    {
        $basePath = public_path('images/tarot');
        $directories = File::isDirectory($basePath) ? File::directories($basePath) : [];

        $decks = collect($directories)
            ->map(fn (string $path) => basename($path))
            ->filter(fn (string $name) => str_starts_with($name, 'mazo_') && $this->hasImages($name))
            ->map(fn (string $name) => [
                'value' => $name,
                'label' => $this->label($name),
                'is_default' => $name === self::DEFAULT_DECK,
            ])
            ->sortBy(fn (array $deck) => $deck['value'] === self::DEFAULT_DECK ? '0' : '1'.$deck['label'])
            ->values()
            ->all();

        if ($decks === []) {
            return [[
                'value' => self::DEFAULT_DECK,
                'label' => 'Mazo placeholder',
                'is_default' => true,
            ]];
        }

        return $decks;
    }

    public function defaultDeck(): string
    {
        return self::DEFAULT_DECK;
    }

    public function normalizeDeck(?string $deck): string
    {
        $deck = Str::of($deck ?? self::DEFAULT_DECK)->lower()->replaceMatches('/[^a-z0-9_\\-]/', '')->toString();
        $available = collect($this->decks())->pluck('value');

        return $available->contains($deck) ? $deck : self::DEFAULT_DECK;
    }

    public function imageFor(TarotCard $card, ?string $deck): string
    {
        $deck = $this->normalizeDeck($deck);
        $deckPath = public_path("images/tarot/{$deck}");
        $index = $this->imageIndex($deckPath);

        foreach ($this->candidateKeys($card->name) as $candidate) {
            if (isset($index[$candidate])) {
                return "/images/tarot/{$deck}/{$index[$candidate]}";
            }
        }

        foreach (['placeholder', 'card-placeholder', 'dorso'] as $fallback) {
            if (isset($index[$fallback])) {
                return "/images/tarot/{$deck}/{$index[$fallback]}";
            }
        }

        return $card->image_path ?: '/images/tarot/card-placeholder.svg';
    }

    public function exists(?string $deck): bool
    {
        if ($deck === null || $deck === '') {
            return true;
        }

        return collect($this->decks())->pluck('value')->contains($deck);
    }

    private function hasImages(string $deck): bool
    {
        return $this->imageIndex(public_path("images/tarot/{$deck}")) !== [];
    }

    private function imageIndex(string $deckPath): array
    {
        if (! File::isDirectory($deckPath)) {
            return [];
        }

        return collect(File::files($deckPath))
            ->filter(fn ($file) => in_array(Str::lower($file->getExtension()), self::EXTENSIONS, true))
            ->sortByDesc(fn ($file) => array_search(Str::lower($file->getExtension()), self::EXTENSIONS, true))
            ->mapWithKeys(fn ($file) => [$this->key($file->getFilenameWithoutExtension()) => $file->getFilename()])
            ->all();
    }

    private function candidateKeys(string $cardName): array
    {
        $keys = [$this->key($cardName)];

        $numberedRanks = [
            'as de ' => '1 de ',
            'dos de ' => '2 de ',
            'tres de ' => '3 de ',
            'cuatro de ' => '4 de ',
            'cinco de ' => '5 de ',
            'seis de ' => '6 de ',
            'siete de ' => '7 de ',
            'ocho de ' => '8 de ',
            'nueve de ' => '9 de ',
            'diez de ' => '10 de ',
        ];

        $lowerName = Str::of($cardName)->lower()->toString();
        foreach ($numberedRanks as $text => $number) {
            if (str_starts_with($lowerName, $text)) {
                $keys[] = $this->key(Str::replaceFirst($text, $number, $lowerName));
            }
        }

        return array_values(array_unique($keys));
    }

    private function key(string $value): string
    {
        $plain = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;

        return Str::of($plain)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '')
            ->toString();
    }

    private function label(string $deck): string
    {
        return Str::of($deck)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }
}
