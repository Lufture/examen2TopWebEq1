<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuscarCatalogoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo'    => ['nullable', 'string', 'max:150'],
            'categoria' => ['nullable', 'string', 'max:60'],
            'actor'     => ['nullable', 'string', 'max:80'],
            'idioma'    => ['nullable', 'string', 'max:40'],
            'page'      => ['nullable', 'integer', 'min:1'],
        ];
    }
}
