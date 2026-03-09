<?php

namespace App\Http\Requests\V1\StoreRate;

use Illuminate\Foundation\Http\FormRequest;

class CreateStoreRateRequest extends FormRequest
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
            'store_id' => 'required|uuid|exists:stores,id',
            'rate' => 'required|integer|between:1,5',
            'comment' => 'sometimes|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'store_id.required' => 'Store ID is required.',
            'store_id.uuid' => 'Store ID must be a valid UUID.',
            'store_id.exists' => 'Selected store is invalid.',
            'rate.required' => 'Rating is required.',
            'rate.integer' => 'Rating must be an integer.',
            'rate.between' => 'Rating must be between 1 and 5.',
            'comment.max' => 'Comment may not be greater than 1000 characters.',
        ];
    }
}
