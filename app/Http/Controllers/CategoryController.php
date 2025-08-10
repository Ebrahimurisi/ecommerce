<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('supplier')->orderBy('created_at', 'desc')->paginate(10);
        return view('categories.index', compact('categories'));
    }

  public function create()
{
    $mainCategories = Category::where('is_main', true)->get();
    $suppliers = Supplier::all();

    return view('categories.create', compact('mainCategories', 'suppliers'));
}


    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('categories.index')->with('success', 'تم إضافة الفئة بنجاح');
    }

    public function edit(Category $category)
    {
        $suppliers = Supplier::where('is_active', true)->get();
        return view('categories.edit', compact('category', 'suppliers'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success', 'تم تحديث بيانات الفئة');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'تم حذف الفئة');
    }
}
