@extends('layouts.admin')

@section('title', 'إضافة مورد جديد')

@section('content')
<div class="container p-4 bg-white rounded shadow-sm">
    <h1 class="mb-4">إضافة مورد جديد</h1>

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم المورد</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="contact_info" class="form-label">بيانات الاتصال</label>
            <textarea id="contact_info" name="contact_info" rows="3" class="form-control @error('contact_info') is-invalid @enderror">{{ old('contact_info') }}</textarea>
            @error('contact_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">ملاحظات</label>
            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="is_active" class="form-label">حالة النشاط</label>
            <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>نشط</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غير نشط</option>
            </select>
            @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-success px-4">حفظ</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary px-4 ms-2">إلغاء</a>
    </form>
</div>
@endsection
