@extends('layouts.admin')

@section('title', 'إضافة علامة تجارية جديدة')

@section('content')
<div class="card p-4">
    <h2>إضافة علامة تجارية جديدة</h2>

    <form action="{{ route('brands.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم العلامة التجارية</label>
            <input type="text" name="name" id="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="supplier_id" class="form-label">المورد</label>
            <select name="supplier_id" id="supplier_id" 
                    class="form-select @error('supplier_id') is-invalid @enderror" required>
                <option value="">اختر المورد</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('brands.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
