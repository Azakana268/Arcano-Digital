<?php

namespace App\Http\Controllers;

use App\Services\TarotDeckAssetService;
use Illuminate\Http\JsonResponse;

class TarotDeckController extends Controller
{
    public function index(TarotDeckAssetService $deckAssetService): JsonResponse
    {
        return response()->json($deckAssetService->decks());
    }
}
