<?php

use App\Http\Controllers\EmpreendimentoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/empreendimentos');

Route::get('/empreendimentos/{empreendimento}/logotipo', [EmpreendimentoController::class, 'logotipo'])
    ->name('empreendimentos.logotipo');

Route::get('/empreendimentos/{empreendimento}/logotipo-thumb', [EmpreendimentoController::class, 'logotipoThumb'])
    ->name('empreendimentos.logotipo_thumb');

Route::resource('empreendimentos', EmpreendimentoController::class);