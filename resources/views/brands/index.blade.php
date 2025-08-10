@extends('layouts.admin')

@section('content')
<div class="container">

    <h1 class="mb-4">إدارة العلامات التجارية</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('brands.create') }}" class="btn btn-primary mb-3">إضافة علامة تجارية جديدة</a>

    <table class="table table-hover table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>اسم العلامة التجارية</th>
                <th>الحالة</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $brand)
            <tr>
                <td>{{ $brand->name }}</td>
                <td>
                    @if($brand->is_active)
                        <span class="badge bg-success">نشطة</span>
                    @else
                        <span class="badge bg-secondary">غير نشطة</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('brands.edit', $brand) }}" class="btn btn-sm btn-warning me-1">تعديل</a>

                    <form action="{{ route('brands.destroy', $brand) }}" method="POST" style="display:inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">لا توجد علامات تجارية حتى الآن.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $brands->links() }}
</div>
@endsection
