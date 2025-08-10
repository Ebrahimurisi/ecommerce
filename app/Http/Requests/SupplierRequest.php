<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    public function authorize()
    {
        return true; // يمكن إضافة صلاحيات هنا لاحقًا
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'contact_info' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean',
        ];
    }
}
