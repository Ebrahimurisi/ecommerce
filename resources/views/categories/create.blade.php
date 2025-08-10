{{-- resources/views/categories/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'إضافة فئة جديدة')

@section('content')
<div class="container p-4 bg-white rounded shadow-sm" style="max-width: 700px;">
    <h1 class="mb-4">إضافة فئة جديدة</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم الفئة</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="is_main" class="form-label">نوع الفئة</label>
            <select id="is_main" name="is_main" class="form-select @error('is_main') is-invalid @enderror" required>
                <option value="1" {{ old('is_main', '1') == '1' ? 'selected' : '' }}>رئيسية</option>
                <option value="0" {{ old('is_main') == '0' ? 'selected' : '' }}>فرعية</option>
            </select>
            @error('is_main')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3" id="parent_category_div" style="display: none;">
            <label for="parent_id" class="form-label">اختر الفئة الرئيسية</label>
            <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                <option value="">اختر الفئة الرئيسية</option>
                @foreach($mainCategories as $cat)
                    <option value="{{ $cat->id }}" {{ old('parent_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="supplier_id" class="form-label">اختر المورد</label>
            <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                <option value="">اختر المورد</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="is_active" class="form-label">حالة النشاط</label>
            <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>نشطة</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غير نشطة</option>
            </select>
            @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">حفظ</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary px-4">إلغاء</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isMainSelect = document.getElementById('is_main');
        const parentDiv = document.getElementById('parent_category_div');

        function toggleParentCategory() {
            if (isMainSelect.value === '0') {
                parentDiv.style.display = 'block';
            } else {
                parentDiv.style.display = 'none';
                document.getElementById('parent_id').value = '';
            }
        }

        isMainSelect.addEventListener('change', toggleParentCategory);
        toggleParentCategory();
    });
</script>
@endsection
