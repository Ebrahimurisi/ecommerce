<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // عرض قائمة الموردين
    public function index()
    {
        $suppliers = Supplier::orderBy('created_at', 'desc')->paginate(10);
        return view('suppliers.index', compact('suppliers'));
    }

    // إظهار نموذج إضافة مورد جديد
    public function create()
    {
        return view('suppliers.create');
    }

    // حفظ مورد جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:suppliers,name',
            'contact_info' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم إضافة المورد بنجاح');
    }

    // إظهار نموذج تعديل مورد موجود
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // تحديث بيانات المورد
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:suppliers,name,' . $supplier->id,
            'contact_info' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم تحديث المورد بنجاح');
    }

    // حذف مورد
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'تم حذف المورد');
    }
}
