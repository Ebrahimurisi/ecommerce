@extends('layouts.admin')

@section('content')
<div class="container">

    <h1 class="mb-4">إدارة الأحجام والوحدات</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('sizes.create') }}" class="btn btn-primary mb-3">إضافة حجم جديد</a>

    @if($sizes->count() > 0)
    <ul class="list-group">
        @foreach($sizes as $size)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $size->name }}</strong>
                <small class="text-muted ms-3">
                    @switch($size->measurement_type)
                        @case('basic')أساسي@break
                        @case('width')عرض@break
                        @case('height')طول@break
                        @case('width_height')عرض وطول@break
                    @endswitch
                </small>
                <small class="text-muted ms-3">
                    العرض: {{ $size->width ?? '-' }}, الطول: {{ $size->height ?? '-' }}
                </small>
            </div>
            <div>
                <a href="{{ route('sizes.edit', $size) }}" class="btn btn-sm btn-primary me-1" title="تعديل">
                    <i class="bi bi-pencil"></i> تعديل
                </a>

                <form action="{{ route('sizes.destroy', $size) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" title="حذف">
                        <i class="bi bi-trash"></i> حذف
                    </button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>

    <div class="mt-3">
        {{ $sizes->links() }}
    </div>
    @else
        <p class="text-center text-muted">لا توجد أحجام حتى الآن.</p>
    @endif
</div>
@endsection
