<?php

namespace App\Http\Requests\V1\Store;

use Illuminate\Foundation\Http\FormRequest;

class CreateStoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'desc' => 'required|string',
            'owner_id' => 'required|exists:users,id',
            'certificate' => 'required|file|mimes:jpg,jpeg,png,gif,bmp,tiff,tif,webp,heic,heif,svg|max:10240',
            'front_id' => 'required|file|image|max:5120',
            'back_id' => 'required|file|image|max:5120',
            'image' => 'required|file|image|max:2048',
            'banner' => 'required|file|image|max:5120',
            'state_id' => 'required|uuid|exists:states,id',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'area' => 'required|string|max:255',
            'street_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'details' => 'required|string',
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
            'title.required' => 'Store title is required.',
            'title.max' => 'Store title may not be greater than 255 characters.',
            'desc.required' => 'Store description is required.',
            'owner_id.required' => 'Owner ID is required.',
            'owner_id.exists' => 'Owner ID must exist in DB.',
            'certificate.required' => 'Certificate file is required.',
            'certificate.file' => 'Certificate must be a file.',
            'certificate.mimes' => 'Certificate must be an image file (jpg, jpeg, png, gif, bmp, tiff, tif, webp, heic, heif, svg).',
            'certificate.max' => 'Certificate file may not be greater than 10MB.',
            'front_id.required' => 'Front ID file is required.',
            'front_id.image' => 'Front ID must be an image file.',
            'front_id.max' => 'Front ID file may not be greater than 5MB.',
            'back_id.required' => 'Back ID file is required.',
            'back_id.image' => 'Back ID must be an image file.',
            'back_id.max' => 'Back ID file may not be greater than 5MB.',
            'image.required' => 'Store image is required.',
            'image.image' => 'Store image must be an image file.',
            'image.max' => 'Store image may not be greater than 2MB.',
            'banner.required' => 'Store banner is required.',
            'banner.image' => 'Store banner must be an image file.',
            'banner.max' => 'Store banner may not be greater than 5MB.',
            'state_id.required' => 'State is required.',
            'state_id.uuid' => 'State ID must be a valid UUID.',
            'state_id.exists' => 'Selected state is invalid.',
            'lat.numeric' => 'Latitude must be a number.',
            'lat.between' => 'Latitude must be between -90 and 90.',
            'lng.numeric' => 'Longitude must be a number.',
            'lng.between' => 'Longitude must be between -180 and 180.',
            'area.required' => 'Area is required.',
            'area.max' => 'Area may not be greater than 255 characters.',
            'street_name.required' => 'Street name is required.',
            'street_name.max' => 'Street name may not be greater than 255 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.max' => 'Phone number may not be greater than 20 characters.',
            'details.required' => 'Store details are required.',
            'filters.*.uuid' => 'Filter ID must be a valid UUID.',
            'filters.*.exists' => 'Selected filter is invalid.',
            'coupons.*.uuid' => 'Coupon ID must be a valid UUID.',
            'coupons.*.exists' => 'Selected coupon is invalid.',
            'discount_id.uuid' => 'Discount ID must be a valid UUID.',
            'discount_id.exists' => 'Selected discount is invalid.',
        ];
    }
}
