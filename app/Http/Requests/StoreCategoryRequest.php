<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**Responsabilidades:
 * Autorizar las solicitudes de creación de categorías
 * Validar los campos name, description y status
 * Rechazar los datos inválidos con una respuesta HTTP 422, cuando la solicitud espera JSON */

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}