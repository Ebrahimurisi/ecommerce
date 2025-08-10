@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تعديل بيانات الفئة</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">اسم الفئة</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">نوع الفئة</label>
            <select name="is_main" class="form-select @error('is_main') is-invalid @enderror" required>
                <option value="1" {{ old('is_main', $category->is_main) == '1' ? 'selected' : '' }}>رئيسية</option>
                <option value="0" {{ old('is_main', $category->is_main) == '0' ? 'selected' : '' }}>فرعية</option>
            </select>
            @error('is_main') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">المورد</label>
            <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                <option value="">اختر المورد</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $category->supplier_id) == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">حالة النشاط</label>
            <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', $category->is_active) == '1' ? 'selected' : '' }}>نشطة</option>
                <option value="0" {{ old('is_active', $category->is_active) == '0' ? 'selected' : '' }}>غير نشطة</option>
            </select>
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
