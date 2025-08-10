{{-- resources/views/products/form.blade.php --}}
@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">{{ $product ? 'تعديل المنتج' : 'إضافة منتج جديد' }}</h2>

        <form action="{{ $product ? route('products.update', $product) : route('products.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($product)
                @method('PUT')
            @endif

            {{-- الاسم، المورد، العلامة --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">اسم المنتج *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $product->name ?? '') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">المورد *</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">اختر المورد</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id ?? '') == $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">العلامة التجارية *</label>
                    <select name="brand_id" class="form-select" required>
                        <option value="">اختر العلامة</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $b->id)>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- وصف المنتج --}}
            <div class="mb-3">
                <label class="form-label">وصف المنتج</label>
                <textarea name="description" class="form-control" rows="4" placeholder="أدخل وصف المنتج">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- الفئات --}}
            <div class="mb-3">
                <label class="form-label">الفئات *</label>
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small mb-1">الفئة الرئيسية</label>
                        <select id="parent_category" class="form-select form-select-sm">
                            <option value="">اختر فئة رئيسية</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small mb-1">الفئات الفرعية المرتبطة</label>
                        <select id="child_category" class="form-select form-select-sm">
                            <option value="">— اختر فئة فرعية —</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label small">الفئات المختارة</label>
                    <div id="selected_categories_box" class="d-flex flex-wrap gap-2">
                        @php
                            $selected = collect(old('categories', $product?->categories->pluck('id') ?? []))->all();
                            $flatChildren = [];
                            foreach ($categories as $c) {
                                foreach ($c->children as $ch) {
                                    $flatChildren[$ch->id] = ['id'=>$ch->id,'name'=>$ch->name];
                                }
                            }
                        @endphp
                        @foreach ($selected as $sid)
                            @if (isset($flatChildren[$sid]))
                                <span class="badge rounded-pill bg-secondary d-inline-flex align-items-center" data-id="{{ $sid }}">
                                    <span class="me-2">{{ $flatChildren[$sid]['name'] }}</span>
                                    <button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-cat" aria-label="Remove"></button>
                                    <input type="hidden" name="categories[]" value="{{ $sid }}">
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
                @error('categories') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- الأسعار والحالة --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">السعر الأساسي *</label>
                    <input type="number" step="0.01" name="sale_price" class="form-control"
                           value="{{ old('sale_price', $product->sale_price ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">سعر التكلفة</label>
                    <input type="number" step="0.01" name="cost_price" class="form-control"
                           value="{{ old('cost_price', $product->cost_price ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">حالة المنتج</label>
                    <select name="is_active" class="form-select">
                        <option value="1" @selected(old('is_active', $product->is_active ?? 1) == 1)>نشط</option>
                        <option value="0" @selected(old('is_active', $product->is_active ?? 1) == 0)>غير نشط</option>
                    </select>
                </div>
            </div>

            {{-- الصور العامة --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">الصورة الرئيسية {{ $product ? '' : '*' }}</label>
                    <input type="file" name="main_image" class="form-control" {{ $product ? '' : 'required' }}>
                    @if ($product && $product->main_image_path)
                        <img src="{{ asset('storage/' . $product->main_image_path) }}" class="mt-2 rounded" style="max-height:90px">
                    @endif
                    @error('main_image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                    {{-- سعر الصورة الرئيسية (اختياري) --}}
                    <div id="mainImagePriceGroup" class="mt-2" style="display:none;">
                        <label class="form-label">سعر الصورة الرئيسية (اختياري)</label>
                        <input type="number" step="0.01" name="main_image_price" class="form-control" placeholder="0.00"
                               value="{{ old('main_image_price', $product->main_image_price ?? '') }}">
                        @error('main_image_price') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">صور إضافية عامة (اختياري)</label>
                    <input type="file" name="images[]" class="form-control" multiple>
                    @error('images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- الألوان العامة (قائمة منسدلة متعددة) --}}
            @php
                $oldColors = collect(old('colors', $product?->colors->pluck('id') ?? []))->map(fn($v)=>(string)$v)->all();
            @endphp
            <div class="mb-4">
                <label class="form-label d-block">الألوان *</label>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="colorsDropdownBtn"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        اختر الألوان
                    </button>
                    <ul class="dropdown-menu p-2" aria-labelledby="colorsDropdownBtn"
                        style="max-height:260px; overflow:auto; min-width:260px">
                        @foreach ($colors as $c)
                            @php $checked = in_array((string)$c->id, $oldColors, true); @endphp
                            <li class="form-check px-2">
                                <input class="form-check-input color-opt" type="checkbox" value="{{ $c->id }}"
                                       id="color_{{ $c->id }}" {{ $checked ? 'checked' : '' }}>
                                <label class="form-check-label ms-1" for="color_{{ $c->id }}">{{ $c->name }}</label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div id="colorsSelectedBox" class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($oldColors as $cid)
                        @php $cObj = $colors->firstWhere('id', (int)$cid); @endphp
                        @if ($cObj)
                            <span class="badge rounded-pill bg-secondary d-inline-flex align-items-center" data-id="{{ $cid }}">
                                <span class="me-2">{{ $cObj->name }}</span>
                                <button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-color" aria-label="Remove"></button>
                                <input type="hidden" name="colors[]" value="{{ $cid }}">
                            </span>
                        @endif
                    @endforeach
                </div>

                {{-- حارس الإلزام --}}
                <input type="text" id="colorsRequiredGuard" required hidden value="{{ count($oldColors) ? '1' : '' }}">

                @error('colors') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- متغيرات الألوان --}}
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label m-0">ألوان المنتج (مع الصور والكمية)</label>
                    <button type="button" id="addColorVariant" class="btn btn-sm btn-outline-primary">+ إضافة لون</button>
                </div>

                <div id="variantsContainer" class="d-flex flex-column gap-3">
                    @php $oldVariants = old('variants'); @endphp

                    @if ($oldVariants)
                        @foreach ($oldVariants as $i => $v)
                            <div class="card p-3 border" data-variant-index="{{ $i }}">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small">اللون</label>
                                        <select name="variants[{{ $i }}][color_id]" class="form-select form-select-sm" required>
                                            <option value="">اختر لون</option>
                                            @foreach ($colors as $c)
                                                <option value="{{ $c->id }}" @selected(($v['color_id'] ?? null) == $c->id)>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">لون رئيسي</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="variants[{{ $i }}][is_primary]" value="1"
                                                   {{ !empty($v['is_primary']) ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">الكمية المتاحة</label>
                                        <input type="number" min="0" class="form-control form-control-sm" name="variants[{{ $i }}][quantity]"
                                               value="{{ $v['quantity'] ?? '' }}" placeholder="0">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">صور اللون</label>
                                        <input type="file" class="form-control form-control-sm" name="variants[{{ $i }}][images][]" multiple>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-variant">حذف</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @elseif($product)
                        @foreach ($product->colors as $i => $pColor)
                            <div class="card p-3 border" data-variant-index="{{ $i }}">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small">اللون</label>
                                        <select name="variants[{{ $i }}][color_id]" class="form-select form-select-sm" required>
                                            <option value="">اختر لون</option>
                                            @foreach ($colors as $c)
                                                <option value="{{ $c->id }}" @selected($pColor->id == $c->id)>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">لون رئيسي</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="variants[{{ $i }}][is_primary]" value="1"
                                                   {{ $pColor->pivot->is_primary ?? 0 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">الكمية المتاحة</label>
                                        <input type="number" min="0" class="form-control form-control-sm" name="variants[{{ $i }}][quantity]"
                                               value="{{ $pColor->pivot->quantity ?? '' }}" placeholder="0">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">صور اللون</label>
                                        <input type="file" class="form-control form-control-sm" name="variants[{{ $i }}][images][]" multiple>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-variant">حذف</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                @error('variants') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('variants.*.color_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('variants.*.quantity') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('variants.*.images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- المقاسات --}}
            @php $computedSizeType = old('size_type') ?? ($product && $product->sizes()->exists() ? 'basic' : ''); @endphp
            <div class="row align-items-end mb-4">
                <div class="col-md-4">
                    <label class="form-label">نوع المقاس *</label>
                    <select name="size_type" id="size_type" class="form-select form-select-sm w-auto" style="min-width:220px" required>
                        <option value="">اختر نوع المقاس</option>
                        <option value="basic" @selected($computedSizeType === 'basic')>أساسي</option>
                        <option value="length_width" @selected($computedSizeType === 'length_width')>طول × عرض</option>
                        <option value="numeric" @selected($computedSizeType === 'numeric')>رقمي</option>
                    </select>
                    @error('size_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4" id="basicSizesContainer" style="display:none;">
                    <label class="form-label">المقاس الأساسي</label>
                    <select name="basic_size_id" id="basic_size_id" class="form-select form-select-sm w-auto" style="min-width:220px">
                        <option value="">اختر المقاس</option>
                        @foreach ($sizes as $sz)
                            <option value="{{ $sz->id }}" @selected(old('basic_size_id', $product?->sizes->pluck('id')->first()) == $sz->id)>{{ $sz->name }}</option>
                        @endforeach
                    </select>
                    @error('basic_size_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4" id="lengthWidthContainer" style="display:none;">
                    <div class="d-flex gap-2">
                        <input type="number" step="0.01" name="length" class="form-control form-control-sm w-auto" style="max-width:120px" placeholder="الطول" value="{{ old('length') }}">
                        <input type="number" step="0.01" name="width" class="form-control form-control-sm w-auto" style="max-width:120px" placeholder="العرض" value="{{ old('width') }}">
                    </div>
                </div>

                <div class="col-md-4" id="numericSizeContainer" style="display:none;">
                    <input type="number" step="0.01" name="numeric_size" class="form-control form-control-sm w-auto" style="max-width:180px" placeholder="المقاس الرقمي" value="{{ old('numeric_size') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-success">حفظ المنتج</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection

@php
    // JSON للفئات
    $categoriesJson = $categories->map(function ($c) {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'children' => $c->children->map(fn($ch) => ['id'=>$ch->id,'name'=>$ch->name])->values(),
        ];
    })->values();
@endphp

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    /* ===== المقاسات ===== */
    const sizeType = document.getElementById('size_type');
    const basicBox = document.getElementById('basicSizesContainer');
    const lwBox = document.getElementById('lengthWidthContainer');
    const numBox = document.getElementById('numericSizeContainer');
    const updateSizeUI = () => {
        basicBox.style.display = 'none';
        lwBox.style.display = 'none';
        numBox.style.display = 'none';
        if (sizeType.value === 'basic') basicBox.style.display = 'block';
        if (sizeType.value === 'length_width') lwBox.style.display = 'block';
        if (sizeType.value === 'numeric') numBox.style.display = 'block';
    };
    sizeType.addEventListener('change', updateSizeUI);
    updateSizeUI();

    /* ===== الفئات: رئيسية → فرعية + شارات ===== */
    const categoriesData = @json($categoriesJson);
    const parentSel   = document.getElementById('parent_category');
    const childSel    = document.getElementById('child_category');
    const selectedBox = document.getElementById('selected_categories_box');
    const selectedIds = new Set(
        Array.from(selectedBox.querySelectorAll('input[name="categories[]"]')).map(i => i.value)
    );

    function clearChildren() {
        childSel.innerHTML = '<option value="">— اختر فئة فرعية —</option>';
    }
    function renderChildren(parentId) {
        clearChildren();
        const parent = categoriesData.find(c => String(c.id) === String(parentId));
        if (!parent) return;
        parent.children.forEach(ch => {
            const opt = document.createElement('option');
            opt.value = ch.id;
            opt.textContent = ch.name;
            childSel.appendChild(opt);
        });
    }

    // لا نختار فئة رئيسية افتراضيًا. نعرض الفروع فقط عند التغيير.
    parentSel.addEventListener('change', () => renderChildren(parentSel.value));

    // إن كان هناك اختيار سابق لفئة فرعية (وضع تعديل/عودة من فاليديشن): عرّف الأب واملأ الفروع.
    const firstSelectedChild = selectedBox.querySelector('input[name="categories[]"]')?.value;
    if (firstSelectedChild) {
        const parentOfSelected = categoriesData.find(p =>
            p.children.some(ch => String(ch.id) === String(firstSelectedChild))
        );
        if (parentOfSelected) {
            parentSel.value = String(parentOfSelected.id);
            renderChildren(parentSel.value);
        }
    } else {
        // لا يوجد اختيار سابق → إبقاء الفروع فارغة مع Placeholder
        clearChildren();
    }

    // إضافة شارات للفئة الفرعية المختارة
    childSel.addEventListener('change', () => {
        const val = childSel.value, text = childSel.selectedOptions[0]?.textContent;
        if (!val) return;
        if (selectedIds.has(val)) { childSel.value = ''; return; }
        selectedIds.add(val);
        const badge = document.createElement('span');
        badge.className = 'badge rounded-pill bg-secondary d-inline-flex align-items-center';
        badge.dataset.id = val;
        badge.innerHTML = `<span class="me-2">${text}</span>
            <button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-cat" aria-label="Remove"></button>
            <input type="hidden" name="categories[]" value="${val}">`;
        selectedBox.appendChild(badge);
        badge.querySelector('.remove-cat').addEventListener('click', () => {
            selectedIds.delete(val);
            badge.remove();
        });
        childSel.value = '';
    });

    /* ===== متغيرات الألوان: إضافة/حذف صف ===== */
    const variantsContainer = document.getElementById('variantsContainer');
    const addBtn = document.getElementById('addColorVariant');
    let variantIndex = {{ isset($oldVariants) ? count($oldVariants) : ($product ? $product->colors->count() : 0) }};

    function addVariantRow() {
        const idx = variantIndex++;
        const html =
`<div class="card p-3 border" data-variant-index="${idx}">
  <div class="row g-3 align-items-end">
    <div class="col-md-3">
      <label class="form-label small">اللون</label>
      <select name="variants[${idx}][color_id]" class="form-select form-select-sm" required>
        <option value="">اختر لون</option>
        @foreach ($colors as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small">لون رئيسي</label>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="variants[${idx}][is_primary]" value="1">
      </div>
    </div>
    <div class="col-md-3">
      <label class="form-label small">الكمية المتاحة</label>
      <input type="number" min="0" class="form-control form-control-sm" name="variants[${idx}][quantity]" placeholder="0">
    </div>
    <div class="col-md-3">
      <label class="form-label small">صور اللون</label>
      <input type="file" class="form-control form-control-sm" name="variants[${idx}][images][]" multiple>
    </div>
    <div class="col-md-1 text-end">
      <button type="button" class="btn btn-sm btn-outline-danger remove-variant">حذف</button>
    </div>
  </div>
</div>`;
        variantsContainer.insertAdjacentHTML('beforeend', html);
        bindRemoveButtons();
    }
    function bindRemoveButtons() {
        variantsContainer.querySelectorAll('.remove-variant').forEach(btn => {
            btn.onclick = () => btn.closest('.card[data-variant-index]').remove();
        });
    }
    bindRemoveButtons();
    addBtn.addEventListener('click', addVariantRow);

    /* ===== الألوان العامة: منسدلة + بادجات + تحقق ===== */
    const colorsMenuChecks = document.querySelectorAll('.color-opt');
    const colorsBox = document.getElementById('colorsSelectedBox');
    const reqGuard = document.getElementById('colorsRequiredGuard');

    function addBadge(id, text) {
        if (colorsBox.querySelector(`span.badge[data-id="${id}"]`)) return;
        const badge = document.createElement('span');
        badge.className = 'badge rounded-pill bg-secondary d-inline-flex align-items-center';
        badge.dataset.id = id;
        badge.innerHTML = `<span class="me-2">${text}</span>
            <button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-color" aria-label="Remove"></button>
            <input type="hidden" name="colors[]" value="${id}">`;
        colorsBox.appendChild(badge);
        badge.querySelector('.remove-color').addEventListener('click', () => {
            const chk = document.getElementById('color_' + id);
            if (chk) chk.checked = false;
            badge.remove();
            updateRequired();
        });
    }
    function updateRequired() {
        const hasAny = colorsBox.querySelectorAll('input[name="colors[]"]').length > 0;
        reqGuard.value = hasAny ? '1' : '';
    }
    colorsMenuChecks.forEach(chk => {
        chk.addEventListener('change', (e) => {
            const id = e.target.value;
            const label = e.target.closest('li').querySelector('label')?.textContent?.trim() || '';
            if (e.target.checked) addBadge(id, label);
            else {
                const badge = colorsBox.querySelector(`span.badge[data-id="${id}"]`);
                if (badge) badge.remove();
            }
            updateRequired();
        });
    });
    updateRequired();

    /* ===== إظهار سعر الصورة الرئيسية عند الحاجة ===== */
    const mainImageInput = document.querySelector('input[name="main_image"]');
    const priceGroup = document.getElementById('mainImagePriceGroup');
    function togglePrice() {
        const hasFile = mainImageInput && mainImageInput.files && mainImageInput.files.length > 0;
        const hasExistingImg = {!! json_encode((bool) ($product && $product->main_image_path)) !!};
        const hasOldValue = "{{ old('main_image_price', $product->main_image_price ?? '') }}" !== "";
        priceGroup.style.display = (hasFile || hasExistingImg || hasOldValue) ? 'block' : 'none';
    }
    if (mainImageInput && priceGroup) {
        mainImageInput.addEventListener('change', togglePrice);
        togglePrice();
    }
});
</script>
@endpush
