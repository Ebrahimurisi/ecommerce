<?php
// app/Http/Requests/ProductRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $mainRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'name'        => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
            'brand_id'    => 'required|exists:brands,id',

            'categories'   => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',

            'description' => 'nullable|string',

            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'is_active'  => 'nullable|boolean',

            'main_image'       => "$mainRule|image|mimes:jpg,jpeg,png,webp|max:4096",
            'images'           => 'sometimes|array',
            'images.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'main_image_price' => 'nullable|numeric|min:0',

            // ألوان عامة: مطلوب اختيار واحد على الأقل
            'colors'   => 'required|array|min:1',
            'colors.*' => 'exists:colors,id',

            // المقاسات
            'size_type'     => 'required|in:basic,length_width,numeric',
            'basic_size_id' => 'required_if:size_type,basic|exists:sizes,id',
            'length'        => 'nullable|numeric|min:0',
            'width'         => 'nullable|numeric|min:0',
            'numeric_size'  => 'nullable|numeric|min:0',

            // متغيرات الألوان (اختيارية)
            'variants'                       => 'nullable|array',
            'variants.*.color_id'           => 'required|exists:colors,id',
            'variants.*.size_id'            => 'nullable|exists:sizes,id',
            'variants.*.quantity'           => 'nullable|integer|min:0',
            'variants.*.sku'                => 'nullable|string|max:100',
            'variants.*.special_price'      => 'nullable|numeric|min:0',
            'variants.*.is_active'          => 'nullable|boolean',
            'variants.*.is_quantity_limited'=> 'nullable|boolean',
            'variants.*.images'             => 'nullable|array',
            'variants.*.images.*'           => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'categories.required'      => 'اختر فئة واحدة على الأقل.',
            'basic_size_id.required_if'=> 'اختر مقاسًا عند اختيار نوع المقاس الأساسي.',
            'variants.*.color_id.required' => 'يجب اختيار لون لكل صف في التركيبات.',
            'colors.required'          => 'اختر لونًا واحدًا على الأقل.',
        ];
    }
}
