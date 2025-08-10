@extends('layouts.admin')

@section('content')
<div class="container">

    <h1 class="mb-4">إدارة الفئات</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">إضافة فئة جديدة</a>

    <table class="table table-hover table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>اسم الفئة</th>
                <th>نوع الفئة</th>
                <th>المورد</th>
                <th>الحالة</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    @if($category->is_main)
                        <span class="badge bg-success">رئيسية</span>
                    @else
                        <span class="badge bg-info text-dark">فرعية</span>
                    @endif
                </td>
                <td>{{ $category->supplier->name }}</td>
                <td>
                    @if($category->is_active)
                        <span class="badge bg-success">نشطة</span>
                    @else
                        <span class="badge bg-secondary">غير نشطة</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning me-1">تعديل</a>

                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">لا توجد فئات حتى الآن.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
</div>
@endsection
