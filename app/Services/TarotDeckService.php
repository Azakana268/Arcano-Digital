<?php

namespace App\Services;

use App\Models\TarotCard;
use Illuminate\Support\Collection;

class TarotDeckService
{
    public function drawRandomCards(string $question): Collection
    {
        $availableCards = TarotCard::query()->count();
        $amount = $this->determineCardAmount($availableCards, $question);

        return TarotCard::query()->inRandomOrder()->limit($amount)->get()->values();
    }

    private function determineCardAmount(int $availableCards, string $question): int
    {
        $maximum = min(20, max(3, $availableCards));
        $normalizedQuestion = function_exists('mb_strtolower')
            ? mb_strtolower(trim($question))
            : strtolower(trim($question));
        $words = preg_split('/\s+/', $normalizedQuestion, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $letters = preg_match_all('/[a-záéíóúñ]/iu', $normalizedQuestion);
        $vowels = preg_match_all('/[aeiouáéíóú]/iu', $normalizedQuestion);
        $punctuation = preg_match_all('/[?¿!¡.,;:]/u', $normalizedQuestion);

        $entropy = hash('sha256', implode('|', [
            $normalizedQuestion,
            microtime(true),
            bin2hex(random_bytes(16)),
            $availableCards,
            getmypid(),
        ]));

        $chunks = str_split($entropy, 2);
        $entropyScore = 0;

        foreach ($chunks as $index => $chunk) {
            $entropyScore += hexdec($chunk) * ($index + 1);
        }

        $textScore = (count($words) * 11)
            + ($letters * 3)
            + ($vowels * 5)
            + ($punctuation * 7)
            + (strlen($normalizedQuestion) % 18);

        $cursor = ($textScore + random_int(0, 255)) % count($chunks);
        $mixScore = $entropyScore + $textScore;

        for ($round = 1; $round <= 7; $round++) {
            $chunkValue = hexdec($chunks[$cursor]);
            $mixScore += ($chunkValue * ($round + 3)) + random_int(0, 255);
            $cursor = ($cursor + $chunkValue + $textScore + $round) % count($chunks);
        }

        $amount = 3 + ($mixScore % 18);

        return max(3, min($maximum, $amount));
    }
}
