@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <h1 class="mb-4 text-center">إدارة الألوان</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('colors.create') }}" class="btn btn-primary">إضافة لون جديد</a>
        <div>
            إجمالي الألوان: <strong>{{ $colors->total() }}</strong>
        </div>
    </div>

    <table class="table table-striped table-bordered table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>اسم اللون</th>
                <th>رمز Hex</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($colors as $color)
            <tr>
                <td>{{ $color->name }}</td>
                <td>
                    <div style="background-color: {{ $color->hex_code }}; width:70px; height:30px; border-radius: 6px; margin: 0 auto;"></div>
                    <small>{{ $color->hex_code }}</small>
                </td>
                <td>
                    @if($color->is_active)
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-secondary">غير نشط</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('colors.edit', $color) }}" class="btn btn-sm btn-warning me-1" title="تعديل اللون">تعديل</a>

                    <form action="{{ route('colors.destroy', $color) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف اللون؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="حذف اللون">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">لا توجد ألوان مضافة حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $colors->links() }}
    </div>

</div>
@endsection
