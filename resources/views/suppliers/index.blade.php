@extends('layouts.admin')

@section('content')
<div class="container">

    <h1 class="mb-4">إدارة الموردين</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">إضافة مورد جديد</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>اسم المورد</th>
                <th>بيانات الاتصال</th>
                <th>ملاحظات</th>
                <th>الحالة</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->contact_info ?? '-' }}</td>
                    <td>{{ $supplier->notes ?? '-' }}</td>
                    <td>
                        @if($supplier->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-secondary">غير نشط</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">تعديل</a>

                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" style="display:inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">لا يوجد موردين حتى الآن.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $suppliers->links() }}
</div>
@endsection
