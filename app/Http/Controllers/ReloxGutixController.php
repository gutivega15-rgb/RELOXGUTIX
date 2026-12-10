<?php

namespace App\Http\Controllers;

use App\Models\Reloj;
use App\Services\TrmService;
use Illuminate\Contracts\View\View;

class ReloxGutixController extends Controller
{
    public function trm(TrmService $trmService): View
    {
        $trmCop = $trmService->obtenerCopPorUsd();
        $relojes = Reloj::all();

        return view('reloxgutix.trm', compact('trmCop', 'relojes'));
    }
}
