<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('oraculo:estado', function () {
    $this->info('Oraculo Local listo para consultar cartas.');
});
