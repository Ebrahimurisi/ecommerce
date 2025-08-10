@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تعديل العلامة التجارية</h1>

    <form action="{{ route('brands.update', $brand) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">اسم العلامة التجارية</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $brand->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">حالة النشاط</label>
            <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', $brand->is_active) == '1' ? 'selected' : '' }}>نشطة</option>
                <option value="0" {{ old('is_active', $brand->is_active) == '0' ? 'selected' : '' }}>غير نشطة</option>
            </select>
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('brands.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
