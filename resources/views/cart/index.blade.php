@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2>سلة التسوق</h2>

    @if($cart->items->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>صورة</th>
                <th>اسم المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الإجمالي</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart->items as $item)
                @php
                    $total += $item->product->sale_price * $item->quantity;
                @endphp
                <tr>
                    <td><img src="{{ asset('storage/' . $item->product->main_image_path) }}" width="50" /></td>
                    <td>{{ $item->product->name }}</td>
                    <td>
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 60px;" />
                            <button type="submit" class="btn btn-sm btn-primary">تحديث</button>
                        </form>
                    </td>
                    <td>{{ number_format($item->product->sale_price, 2) }} ريال</td>
                    <td>{{ number_format($item->product->sale_price * $item->quantity, 2) }} ريال</td>
                    <td>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-end"><strong>الإجمالي</strong></td>
                <td><strong>{{ number_format($total, 2) }} ريال</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    @else
        <p>السلة فارغة</p>
    @endif
</div>
@endsection
