<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCutRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'cut_name' => ['required', 'string', 'max:255', 'unique:cuts,cut_name'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['decimal:100,5000', 'required'],
            'sale' => ['required', 'integer', 'min:0']
        ];
    }
}
