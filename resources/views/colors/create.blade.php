@extends('layouts.admin')

@section('title', 'إضافة لون جديد')

@section('content')
<div class="card p-4">
    <h2>إضافة لون جديد</h2>

    <form action="{{ route('colors.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم اللون</label>
            <input type="text" name="name" id="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="hex_code" class="form-label">رمز اللون (Hex)</label>
            <input type="color" name="hex_code" id="hex_code" 
                   class="form-control form-control-color @error('hex_code') is-invalid @enderror" 
                   value="{{ old('hex_code', '#000000') }}" required>
            @error('hex_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="is_active" class="form-label">حالة النشاط</label>
            <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>نشط</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غير نشط</option>
            </select>
            @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('colors.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
