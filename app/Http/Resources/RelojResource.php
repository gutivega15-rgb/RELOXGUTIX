<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RelojResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'sku' => $this->sku,
            'marca' => $this->marca,
            'precio_cop' => $this->precio_cop,
            'stock' => $this->stock,
            'activo' => $this->activo,
        ];
    }
}
