<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRelojRequest;
use App\Http\Requests\UpdateRelojRequest;
use App\Http\Resources\RelojResource;
use App\Models\Reloj;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class RelojController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $relojes = Reloj::query()
            ->when($request->filled('buscar'), function (Builder $query) use ($request): void {
                $buscar = $request->string('buscar')->toString();

                $query->where(function (Builder $query) use ($buscar): void {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('marca', 'like', "%{$buscar}%")
                        ->orWhere('sku', 'like', "%{$buscar}%");
                });
            })
            ->paginate(10);

        return RelojResource::collection($relojes);
    }

    public function store(StoreRelojRequest $request): JsonResponse
    {
        $reloj = Reloj::create($request->validated());

        return (new RelojResource($reloj))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Reloj $reloj): RelojResource
    {
        return new RelojResource($reloj);
    }

    public function update(UpdateRelojRequest $request, Reloj $reloj): RelojResource
    {
        $reloj->update($request->validated());

        return new RelojResource($reloj);
    }

    public function destroy(Reloj $reloj): Response
    {
        $reloj->delete();

        return response()->noContent();
    }
}
