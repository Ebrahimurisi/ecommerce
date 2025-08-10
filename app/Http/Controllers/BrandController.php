<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Supplier;


class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('created_at', 'desc')->paginate(10);
        return view('brands.index', compact('brands'));
    }

public function create()
{
    $mainCategories = Category::where('is_main', true)->get();
    $suppliers = Supplier::all();

    return view('brands.create', compact('mainCategories', 'suppliers'));
}

    public function store(BrandRequest $request)
    {
        Brand::create($request->validated());
        return redirect()->route('brands.index')->with('success', 'تم إضافة العلامة التجارية بنجاح');
    }

    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        Brand::create($request->validated());
        return redirect()->route('brands.index')->with('success', 'تم تحديث العلامة التجارية');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'تم حذف العلامة التجارية');
    }
}
