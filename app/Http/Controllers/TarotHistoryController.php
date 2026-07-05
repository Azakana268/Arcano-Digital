<?php

namespace App\Http\Controllers;

use App\Models\TarotReading;
use App\Services\CardPositionService;
use Illuminate\Http\JsonResponse;

class TarotHistoryController extends Controller
{
    public function index(): JsonResponse
    {
        $readings = TarotReading::query()
            ->latest()
            ->withCount('cards')
            ->limit(30)
            ->get()
            ->map(fn ($reading) => [
                'id' => $reading->id,
                'question' => $reading->question,
                'cards_count' => $reading->cards_count,
                'created_at' => $reading->created_at?->format('d-m-Y H:i'),
            ]);

        return response()->json($readings);
    }

    public function show(TarotReading $reading, CardPositionService $positionService): JsonResponse
    {
        $reading->load('cards.tarotCard');

        return response()->json([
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
                'position_class' => $positionService->cssClass($item->position),
                'meaning' => $item->meaning_snapshot,
                'image_path' => $item->image_path_snapshot ?: $item->tarotCard->image_path,
            ]),
        ]);
    }
}
