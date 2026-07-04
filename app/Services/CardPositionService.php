<?php

namespace App\Services;

class CardPositionService
{
    private const POSITIONS = ['Normal', 'Invertida', 'Lateral izquierda', 'Lateral derecha'];

    public function randomPosition(): string
    {
        return self::POSITIONS[array_rand(self::POSITIONS)];
    }

    public function cssClass(string $position): string
    {
        return match ($position) {
            'Invertida' => 'is-reversed',
            'Lateral izquierda' => 'is-left',
            'Lateral derecha' => 'is-right',
            default => 'is-normal',
        };
    }
}
