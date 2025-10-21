<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => 'sometimes|string|max:255',
            'address'     => 'sometimes|string|max:255',
            'size'       => 'sometimes|numeric|min:0',
            'bedrooms'       => 'sometimes|numeric|min:0',
            'bathrooms'       => 'sometimes|numeric|min:0',
            'price'       => 'sometimes|numeric|min:0',
            'image'       => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'sometimes|string',
            'type' => 'sometimes|in:villa,appartement,maison',
            'status'      => 'sometimes|in:disponible,vendu',
        ];

    }
}
