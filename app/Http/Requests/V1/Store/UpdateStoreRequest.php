<?php

namespace App\Http\Requests\V1\Store;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'desc' => 'sometimes|string',
            'certificate' => 'sometimes|file|mimes:jpg,jpeg,png,gif,bmp,tiff,tif,webp,heic,heif,svg|max:10240',
            'front_id' => 'sometimes|file|image|max:5120',
            'back_id' => 'sometimes|file|image|max:5120',
            'image' => 'sometimes|file|image|max:2048',
            'banner' => 'sometimes|file|image|max:5120',
            'state_id' => 'sometimes|uuid|exists:states,id',
            'lat' => 'sometimes|numeric|between:-90,90|required_with:lng',
            'lng' => 'sometimes|numeric|between:-180,180|required_with:lat',
            'area' => 'sometimes|string|max:255',
            'street_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'details' => 'sometimes|string',
            'is_active' => 'sometimes|boolean',
            'whatsapp_request' => 'sometimes|boolean',
            'whatsapp_details' => 'sometimes|boolean',
            'filters' => 'sometimes|array',
            'filters.*' => 'uuid|exists:filters,id',
            'coupons' => 'sometimes|array',
            'coupons.*' => 'uuid|exists:coupons,id',
            'discount_id' => 'sometimes|uuid|exists:discounts,id',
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
            'title.max' => 'Store title may not be greater than 255 characters.',
            'certificate.file' => 'Certificate must be a file.',
            'certificate.mimes' => 'Certificate must be an image file (jpg, jpeg, png, gif, bmp, tiff, tif, webp, heic, heif, svg).',
            'certificate.max' => 'Certificate file may not be greater than 10MB.',
            'front_id.image' => 'Front ID must be an image file.',
            'front_id.max' => 'Front ID file may not be greater than 5MB.',
            'back_id.image' => 'Back ID must be an image file.',
            'back_id.max' => 'Back ID file may not be greater than 5MB.',
            'image.image' => 'Store image must be an image file.',
            'image.max' => 'Store image may not be greater than 2MB.',
            'banner.image' => 'Store banner must be an image file.',
            'banner.max' => 'Store banner may not be greater than 5MB.',
            'state_id.uuid' => 'State ID must be a valid UUID.',
            'state_id.exists' => 'Selected state is invalid.',
            'lat.numeric' => 'Latitude must be a number.',
            'lat.between' => 'Latitude must be between -90 and 90.',
            'lat.required_with' => 'Latitude is required when longitude is provided.',
            'lng.numeric' => 'Longitude must be a number.',
            'lng.between' => 'Longitude must be between -180 and 180.',
            'lng.required_with' => 'Longitude is required when latitude is provided.',
            'area.max' => 'Area may not be greater than 255 characters.',
            'street_name.max' => 'Street name may not be greater than 255 characters.',
            'phone.max' => 'Phone number may not be greater than 20 characters.',
            'is_active.boolean' => 'Is active field must be true or false.',
            'whatsapp_request.boolean' => 'WhatsApp request field must be true or false.',
            'whatsapp_details.boolean' => 'WhatsApp details field must be true or false.',
            'filters.*.uuid' => 'Filter ID must be a valid UUID.',
            'filters.*.exists' => 'Selected filter is invalid.',
            'coupons.*.uuid' => 'Coupon ID must be a valid UUID.',
            'coupons.*.exists' => 'Selected coupon is invalid.',
            'discount_id.uuid' => 'Discount ID must be a valid UUID.',
            'discount_id.exists' => 'Selected discount is invalid.',
        ];
    }
}
