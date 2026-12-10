<?php

namespace App\Http\Requests;

use App\Models\Reloj;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRelojRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        $reloj = $this->route('reloj');

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'sku' => [
                'sometimes',
                'required',
                'string',
                'max:60',
                Rule::unique('relojes', 'sku')->ignore($reloj instanceof Reloj ? $reloj->getKey() : $reloj),
            ],
            'marca' => ['sometimes', 'required', 'string', 'max:80'],
            'precio_cop' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'required', 'boolean'],
        ];
    }
}
