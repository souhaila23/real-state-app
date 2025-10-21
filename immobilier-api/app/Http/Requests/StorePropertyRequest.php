<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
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
        'title' => 'required|string|min:3',
        'address' => 'required|string',
        'size' => 'nullable|integer|min:10',
        'price' => 'required|numeric|min:1000',
        'bedrooms' => 'nullable|integer|min:0',
        'bathrooms' => 'nullable|integer|min:0',
        'type' => 'required|string',
        'image' => 'nullable|file|image|max:2048', // max 2MB
        'description' => 'required|string|min:5',
        'status' => 'required|string',
       
        ];
    }
}
