<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ColorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:colors,name',
            'hex_code' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'hex_code.regex' => 'يرجى إدخال رمز لون صحيح بصيغة Hex مثل: #FF5733',
        ];
    }
}
