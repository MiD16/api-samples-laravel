<?php

namespace App\Http\Requests\V1\StoreRate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRateRequest extends FormRequest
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
            'rate' => 'sometimes|integer|between:1,5',
            'comment' => 'nullable|string|max:1000'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rate.integer' => 'The rating must be an integer.',
            'rate.between' => 'The rating must be between 1 and 5.',
            'comment.max' => 'The comment may not be greater than 1000 characters.',
        ];
    }
}
