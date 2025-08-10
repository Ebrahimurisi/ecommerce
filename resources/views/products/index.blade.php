@extends('layouts.admin')

@section('title', 'لوحة عرض المنتجات')

@section('content')
<h1 class="mb-4">لوحة عرض المنتجات</h1>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-4">إضافة منتج جديد</a>

<div class="row g-4">
    @foreach($products as $product)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                @if($product->main_image_path)
                    <img src="{{ asset('storage/'.$product->main_image_path) }}"
                         class="card-img-top"
                         alt="{{ $product->name }}"
                         style="height: 250px; object-fit: cover; width: 100%;">
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $product->name }}</h5>
                    <p class="card-text mb-2">السعر: {{ number_format($product->sale_price, 2) }} ريال</p>
                    <p class="mb-3">
                        الحالة:
                        @if($product->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-secondary">غير نشط</span>
                        @endif
                    </p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info">عرض</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">تعديل</a>

                        <form action="{{ route('products.destroy', $product) }}"
                              method="POST"
                              onsubmit="return confirm('هل أنت متأكد من الحذف؟');"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">حذف</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- (اختياري) لو تستخدم paginate() في الكنترولر --}}
@if(method_exists($products, 'links'))
    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endif
@endsection
