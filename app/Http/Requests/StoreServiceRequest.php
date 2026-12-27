<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    /**
     * Determina si la solicitud está autorizada.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para registrar un servicio.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'description' => ['nullable', 'string'],

            'base_price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'estimated_duration' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'status' => ['sometimes', 'boolean'],
        ];
    }
}