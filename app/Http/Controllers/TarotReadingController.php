<?php

namespace App\Http\Controllers;

use App\Models\TarotReading;
use App\Services\CardPositionService;
use App\Services\OllamaService;
use App\Services\TarotDeckAssetService;
use App\Services\TarotDeckService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarotReadingController extends Controller
{
    public function store(
        Request $request,
        TarotDeckService $deckService,
        TarotDeckAssetService $deckAssetService,
        CardPositionService $positionService,
        OllamaService $ollamaService
    ): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:5', 'max:800'],
            'deck' => [
                'nullable',
                'string',
                'max:80',
                function ($attribute, $value, $fail) use ($deckAssetService) {
                    if (! $deckAssetService->exists($value)) {
                        $fail('El mazo seleccionado ya no está disponible. Elige otro mazo de la lista.');
                    }
                },
            ],
        ]);

        $deck = $deckAssetService->normalizeDeck($validated['deck'] ?? null);
        $cards = $this->drawPayload($deckService, $deckAssetService, $positionService, $validated['question'], $deck);
        $interpretation = $ollamaService->interpret($validated['question'], $cards);

        $reading = DB::transaction(function () use ($validated, $cards, $interpretation, $deck) {
            $reading = TarotReading::create([
                'question' => $validated['question'],
                'deck_name' => $deck,
                'ai_interpretation' => $interpretation,
            ]);

            foreach ($cards as $card) {
                $reading->cards()->create([
                    'tarot_card_id' => $card['id'],
                    'card_index' => $card['card_index'],
                    'position' => $card['position'],
                    'meaning_snapshot' => $card['meaning'],
                    'image_path_snapshot' => $card['image_path'],
                ]);
            }

            return $reading->load('cards.tarotCard');
        });

        return response()->json($this->readingPayload($reading));
    }

    private function drawPayload(
        TarotDeckService $deckService,
        TarotDeckAssetService $deckAssetService,
        CardPositionService $positionService,
        string $question,
        string $deck
    ): array
    {
        return $deckService->drawRandomCards($question)->map(function ($card, int $index) use ($deckAssetService, $positionService, $deck) {
            $position = $positionService->randomPosition();

            return [
                'id' => $card->id,
                'name' => $card->name,
                'arcana' => $card->arcana,
                'card_index' => $index + 1,
                'position' => $position,
                'position_class' => $positionService->cssClass($position),
                'meaning' => $card->meaning,
                'image_path' => $deckAssetService->imageFor($card, $deck),
            ];
        })->values()->all();
    }

    private function readingPayload(TarotReading $reading): array
    {
        return [
            'id' => $reading->id,
            'question' => $reading->question,
            'deck_name' => $reading->deck_name,
            'ai_interpretation' => $reading->ai_interpretation,
            'created_at' => $reading->created_at?->format('d-m-Y H:i'),
            'cards' => $reading->cards->map(fn ($item) => [
                'id' => $item->tarotCard->id,
                'name' => $item->tarotCard->name,
                'arcana' => $item->tarotCard->arcana,
                'card_index' => $item->card_index,
                'position' => $item->position,
                'position_class' => app(CardPositionService::class)->cssClass($item->position),
                'meaning' => $item->meaning_snapshot,
                'image_path' => $item->image_path_snapshot ?: $item->tarotCard->image_path,
            ]),
        ];
    }
}
