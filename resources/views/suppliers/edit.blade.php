@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تعديل بيانات المورد</h1>

    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">اسم المورد</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $supplier->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="contact_info" class="form-label">بيانات الاتصال</label>
            <textarea class="form-control @error('contact_info') is-invalid @enderror" id="contact_info" name="contact_info" rows="3">{{ old('contact_info', $supplier->contact_info) }}</textarea>
            @error('contact_info') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">ملاحظات</label>
            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $supplier->notes) }}</textarea>
            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">حالة النشاط</label>
            <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', $supplier->is_active) == '1' ? 'selected' : '' }}>نشط</option>
                <option value="0" {{ old('is_active', $supplier->is_active) == '0' ? 'selected' : '' }}>غير نشط</option>
            </select>
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
