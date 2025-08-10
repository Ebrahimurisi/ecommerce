@extends('layouts.admin')

@section('title', 'تفاصيل المنتج')

@section('content')
<style>
  /* —— إعداد وضع مدمج —— */
  .page-wrap{max-width:880px;margin:0 auto}
  .card-compact{border:1px solid #eef0f2;border-radius:.6rem}
  .card-compact>.card-body{padding:.75rem}
  .section-title{
    font-weight:700;font-size:.95rem;margin-bottom:.5rem;
    border-right:3px solid #0d6efd;padding-right:.45rem; line-height:1
  }
  h3.page-title{font-size:1.25rem;margin-bottom:1rem}

  /* صورة رئيسية ومصغّرات */
  .product-hero{width:100%;max-height:220px;object-fit:cover;border-radius:.5rem}
  .thumbs{display:flex;gap:.35rem;overflow-x:auto;margin-top:.4rem}
  .thumbs::-webkit-scrollbar{height:6px}
  .thumbs::-webkit-scrollbar-thumb{background:#cfd4da;border-radius:6px}
  .thumb{width:48px;height:48px;object-fit:cover;border-radius:.4rem;border:1px solid #e5e7eb}
  .thumb.is-primary{outline:2px solid #0d6efd}

  /* ميتا */
  .meta{font-size:.95rem}
  .meta .row>div{margin-bottom:.25rem}
  .meta .label{color:#6c757d;min-width:72px;display:inline-block}

  /* كروت الصور الإضافية */
  .img-card{height:120px;object-fit:cover;border-top-left-radius:.6rem;border-top-right-radius:.6rem}
  .badge-pill{border-radius:50rem}
  .color-dot{display:inline-block;width:11px;height:11px;border-radius:50%;border:1px solid rgba(0,0,0,.15);vertical-align:middle;margin-left:.25rem}

  /* جدول التركيبات */
  .table-sm td, .table-sm th{padding:.4rem .5rem;font-size:.92rem}
</style>

<div class="container page-wrap" dir="rtl">
  <h3 class="page-title">تفاصيل المنتج: {{ $product->name }}</h3>

  {{-- الصف الأعلى: الصورة + المعلومات --}}
  <div class="row g-2">
    {{-- العمود الأيسر: الصورة --}}
    <div class="col-lg-5">
      <div class="card card-compact">
        <div class="card-body">
          <div class="section-title">الصورة الرئيسية</div>
          @if($product->main_image_path)
            <img src="{{ asset('storage/' . $product->main_image_path) }}" class="product-hero" alt="{{ $product->name }}">
          @else
            <div class="text-muted small">لا توجد صورة رئيسية.</div>
          @endif

          @if($product->images->count())
            <div class="thumbs">
              @foreach($product->images as $img)
                <img src="{{ asset('storage/' . $img->image_path) }}"
                     class="thumb {{ $img->is_primary ? 'is-primary' : '' }}"
                     alt="thumb">
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- العمود الأيمن: معلومات مختصرة --}}
    <div class="col-lg-7">
      <div class="card card-compact h-100">
        <div class="card-body">
          <div class="section-title">الوصف</div>
          <p class="text-muted mb-2" style="min-height:18px">{{ $product->description ?: '—' }}</p>

          <div class="meta">
            <div class="row">
              <div class="col-sm-6"><span class="label">المورد:</span> <strong>{{ $product->supplier->name ?? '-' }}</strong></div>
              <div class="col-sm-6"><span class="label">العلامة:</span> <strong>{{ $product->brand->name ?? '-' }}</strong></div>

              <div class="col-sm-6">
                <span class="label">السعر:</span>
                <strong>{{ number_format($product->sale_price, 2) }}</strong> ر.س
              </div>
              <div class="col-sm-6">
                <span class="label">الحالة:</span>
                @if($product->is_active)
                  <span class="badge bg-success">نشط</span>
                @else
                  <span class="badge bg-secondary">غير نشط</span>
                @endif
              </div>

              @if(!is_null($product->main_image_price))
                <div class="col-sm-12">
                  <span class="badge bg-info text-dark">سعر الصورة: {{ number_format($product->main_image_price,2) }} ر.س</span>
                </div>
              @endif

              <div class="col-sm-12">
                <span class="label">الفئات:</span>
                @foreach($product->categories as $cat)
                  <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                @endforeach
              </div>

              <div class="col-sm-12">
                <span class="label">الألوان:</span>
                @foreach($product->colors as $clr)
                  <span class="badge badge-pill" style="background: {{ $clr->hex_code }}; color:#fff">{{ $clr->name }}</span>
                @endforeach
              </div>

              <div class="col-sm-12">
                <span class="label">المقاسات:</span>
                @forelse($product->sizes as $sz)
                  <span class="badge bg-secondary">{{ $sz->name }}</span>
                @empty
                  <span class="text-muted">—</span>
                @endforelse
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- الصور الإضافية --}}
  <div class="card card-compact mt-3">
    <div class="card-body">
      <div class="section-title">الصور الإضافية المرتبطة بالألوان</div>

      @if($product->images->count())
        <div class="row g-2">
          @foreach($product->images as $image)
            <div class="col-6 col-md-4">
              <div class="card h-100 card-compact">
                <img src="{{ asset('storage/' . $image->image_path) }}" class="img-card" alt="img">
                <div class="px-2 pt-2 pb-1 d-flex justify-content-between align-items-center">
                  @php $c = $image->color ?? null; @endphp
                  <div class="small">
                    @if($c)
                      <span class="badge bg-light text-dark border">
                        {{ $c->name }} <span class="color-dot" style="background: {{ $c->hex_code }}"></span>
                      </span>
                    @else
                      <span class="text-muted">بدون لون</span>
                    @endif
                  </div>
                  @if($image->is_primary)
                    <span class="badge bg-success">رئيسية</span>
                  @else
                    <span class="text-muted small">غير رئيسية</span>
                  @endif
                </div>
                <div class="px-2 pb-2 d-flex gap-1">
                  <form action="{{ route('products.images.delete', $image->id) }}" method="POST"
                        onsubmit="return confirm('حذف الصورة؟');" class="flex-fill">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100">حذف</button>
                  </form>
                  @unless($image->is_primary)
                    <form action="{{ route('products.images.set_primary', $image->id) }}" method="POST" class="flex-fill">
                      @csrf
                      <button class="btn btn-sm btn-outline-primary w-100">تعيين رئيسية</button>
                    </form>
                  @endunless
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-muted small">لا توجد صور إضافية.</div>
      @endif
    </div>
  </div>

  {{-- التركيبات --}}
  <div class="card card-compact mt-3 mb-4">
    <div class="card-body">
      <div class="section-title">التركيبات (الألوان + الأحجام)</div>

      @if($product->variants->count())
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>اللون</th>
                <th>المقاس</th>
                <th>الكمية</th>
                <th>SKU</th>
                <th>سعر البيع</th>
                <th>الحالة</th>
              </tr>
            </thead>
            <tbody>
              @foreach($product->variants as $v)
                <tr>
                  <td>
                    <span class="badge badge-pill" style="background: {{ $v->color->hex_code }}; color:#fff">
                      {{ $v->color->name }}
                    </span>
                  </td>
                  <td>{{ $v->size->name ?? '—' }}</td>
                  <td>{{ $v->quantity ?? 'غير محدودة' }}</td>
                  <td>{{ $v->sku ?: '—' }}</td>
                  <td>{{ number_format($v->special_price ?: $product->sale_price, 2) }} ر.س</td>
                  <td>
                    @if($v->is_active)
                      <span class="badge bg-success">نشط</span>
                    @else
                      <span class="badge bg-secondary">غير نشط</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-muted small">لا توجد تركيبات حتى الآن.</div>
      @endif

      <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm mt-2">عودة للقائمة</a>
    </div>
  </div>
</div>
@endsection
