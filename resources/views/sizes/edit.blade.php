@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تعديل الحجم</h1>

    <form action="{{ route('sizes.update', $size) }}" method="POST" id="sizeForm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">اسم الحجم</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $size->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="measurement_type" class="form-label">نوع القياس</label>
            <select name="measurement_type" id="measurement_type" class="form-select @error('measurement_type') is-invalid @enderror" required>
                <option value="basic" {{ old('measurement_type', $size->measurement_type) == 'basic' ? 'selected' : '' }}>أساسي</option>
                <option value="width" {{ old('measurement_type', $size->measurement_type) == 'width' ? 'selected' : '' }}>عرض</option>
                <option value="height" {{ old('measurement_type', $size->measurement_type) == 'height' ? 'selected' : '' }}>طول</option>
                <option value="width_height" {{ old('measurement_type', $size->measurement_type) == 'width_height' ? 'selected' : '' }}>عرض وطول</option>
            </select>
            @error('measurement_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 d-none" id="widthField">
            <label for="width" class="form-label">العرض (سم)</label>
            <input type="number" step="0.01" class="form-control @error('width') is-invalid @enderror" id="width" name="width" value="{{ old('width', $size->width) }}">
            @error('width') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 d-none" id="heightField">
            <label for="height" class="form-label">الطول (سم)</label>
            <input type="number" step="0.01" class="form-control @error('height') is-invalid @enderror" id="height" name="height" value="{{ old('height', $size->height) }}">
            @error('height') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('sizes.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const measurementType = document.getElementById('measurement_type');
    const widthField = document.getElementById('widthField');
    const heightField = document.getElementById('heightField');

    function toggleFields() {
        const value = measurementType.value;
        widthField.classList.add('d-none');
        heightField.classList.add('d-none');

        if(value === 'width') {
            widthField.classList.remove('d-none');
        } else if(value === 'height') {
            heightField.classList.remove('d-none');
        } else if(value === 'width_height') {
            widthField.classList.remove('d-none');
            heightField.classList.remove('d-none');
        }
    }

    measurementType.addEventListener('change', toggleFields);
    toggleFields();
});
</script>
@endsection
