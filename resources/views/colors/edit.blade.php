@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تعديل اللون</h1>

    <form action="{{ route('colors.update', $color) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">اسم اللون</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $color->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="hex_code" class="form-label">رمز اللون (Hex)</label>
            <input type="color" name="hex_code" id="hex_code" class="form-control form-control-color @error('hex_code') is-invalid @enderror" value="{{ old('hex_code', $color->hex_code) }}" required>
            @error('hex_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">صورة اللون (اختياري لتغيير الصورة)</label><br>
            @if($color->image_url)
                <img src="{{ $color->image_url }}" alt="{{ $color->name }}" style="width:60px; height:60px; object-fit:cover; border-radius:5px; margin-bottom:10px;">
            @endif
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_primary" id="is_primary" class="form-check-input" value="1" {{ old('is_primary', $color->is_primary) ? 'checked' : '' }}>
            <label for="is_primary" class="form-check-label">لون رئيسي</label>
        </div>

        <div class="mb-3">
            <label for="is_active" class="form-label">حالة النشاط</label>
            <select name="is_active" id="is_active" class="form-select" required>
                <option value="1" {{ old('is_active', $color->is_active) == '1' ? 'selected' : '' }}>نشط</option>
                <option value="0" {{ old('is_active', $color->is_active) == '0' ? 'selected' : '' }}>غير نشط</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('colors.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
