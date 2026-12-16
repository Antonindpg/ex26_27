<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:5|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => "Has d'informar un nom",
            'name.min' => "El nom ha de tenir com a mínim 5 caràcters",
            'name.max' => "El nom ha de tenir com a màxim 255 caràcters",
        ];
    }
}
