<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TrmService
{
    public function obtenerCopPorUsd(): ?float
    {
        $cliente = Http::timeout(10);

        if (app()->isLocal()) {
            $cliente = $cliente->withoutVerifying();
        }

        try {
            $respuesta = $cliente->get(config('services.divisas.url'));
        } catch (ConnectionException $exception) {
            Log::warning('No fue posible conectar con la API de tasas de cambio.', [
                'exception' => $exception->getMessage(),
            ]);

            return null;
        }

        if ($respuesta->failed()) {
            return null;
        }

        $tasa = $respuesta->json('rates.COP');

        return is_numeric($tasa) && (float) $tasa > 0 ? (float) $tasa : null;
    }
}
