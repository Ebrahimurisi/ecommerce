<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
{
    return [
        'name' => 'required|string|max:255',
        'is_main' => 'required|boolean',
        'supplier_id' => 'required|exists:suppliers,id',
        'is_active' => 'required|boolean',
        'parent_id' => 'nullable|exists:categories,id|required_if:is_main,false',
    ];
}

}
