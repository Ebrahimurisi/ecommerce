<?php

namespace App\Http\Controllers;

use App\Http\Requests\ColorRequest;
use App\Models\Color;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::orderBy('created_at', 'desc')->paginate(10);
        return view('colors.index', compact('colors'));
    }

    public function create()
    {
        return view('colors.create');
    }

    public function store(ColorRequest $request)
    {
        $data = $request->validated();

        Color::create([
            'name' => $data['name'],
            'hex_code' => $data['hex_code'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('colors.index')->with('success', 'تم إضافة اللون بنجاح');
    }
}
