<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\{
    Product, ProductImage, Supplier, Category, Brand, Color, Size, ProductColorSizeQuantity
};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'brand','supplier','categories','sizes','images','variants.color','variants.size'
        ])->latest()->paginate(12);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.form', [
            'product'    => null,
            'suppliers'  => Supplier::all(),
            'categories' => Category::with('children')->whereNull('parent_id')->get(),
            'brands'     => Brand::all(),
            'colors'     => Color::all(),
            'sizes'      => Size::all(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('main_image')) {
                $data['main_image_path'] = $request->file('main_image')->store('products', 'public');
            }

            $product = Product::create([
                'name'            => $data['name'],
                'supplier_id'     => $data['supplier_id'],
                'brand_id'        => $data['brand_id'],
                'description'     => $data['description'] ?? null,
                'cost_price'      => $data['cost_price'] ?? 0,
                'sale_price'      => $data['sale_price'],
                'is_active'       => $data['is_active'] ?? 1,
                'main_image_path' => $data['main_image_path'] ?? null,
            ]);

            if ($request->filled('main_image_price')) {
                $product->main_image_price = (float) $data['main_image_price'];
                $product->save();
            }

            $product->categories()->sync($data['categories']);
            $product->colors()->sync($data['colors'] ?? []);

            if (($data['size_type'] ?? null) === 'basic' && !empty($data['basic_size_id'])) {
                $product->sizes()->sync([$data['basic_size_id']]);
            } else {
                $product->sizes()->sync([]);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            $variants = $data['variants'] ?? [];
            foreach ($variants as $i => $variant) {
                $comb = ProductColorSizeQuantity::create([
                    'product_id'          => $product->id,
                    'color_id'            => $variant['color_id'],
                    'size_id'             => $variant['size_id'] ?? null,
                    'quantity'            => $variant['quantity'] ?? null,
                    'sku'                 => $variant['sku'] ?? null,
                    'special_price'       => $variant['special_price'] ?? null,
                    'is_active'           => $variant['is_active'] ?? 1,
                    'is_quantity_limited' => $variant['is_quantity_limited'] ?? 0,
                ]);

                if ($request->hasFile("variants.$i.images")) {
                    foreach ($request->file("variants.$i.images") as $file) {
                        $path = $file->store('products', 'public');
                        ProductImage::create([
                            'product_id' => $product->id,
                            'color_id'   => $variant['color_id'] ?? null,
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'تمت إضافة المنتج بنجاح');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Product store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['save' => 'فشل الحفظ'])->withInput();
        }
    }

    public function edit(Product $product)
    {
        $product->load(['categories','colors','images','sizes','variants.color','variants.size']);

        return view('products.form', [
            'product'    => $product,
            'suppliers'  => Supplier::all(),
            'categories' => Category::with('children')->whereNull('parent_id')->get(),
            'brands'     => Brand::all(),
            'colors'     => Color::all(),
            'sizes'      => Size::all(),
        ]);
    }

    // >>>>>>>>>> الجديدة
    public function show(Product $product)
    {
        $product->load([
            'supplier',
            'brand',
            'categories',
            'colors',
            'sizes',
            'images',
            'variants.color',
            'variants.size',
        ]);

        return view('products.show', compact('product'));
    }
    // <<<<<<<<<<<<<<<<

    public function update(ProductRequest $request, Product $product)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('main_image')) {
                if ($product->main_image_path) {
                    Storage::disk('public')->delete($product->main_image_path);
                }
                $data['main_image_path'] = $request->file('main_image')->store('products', 'public');
            }

            $product->update([
                'name'            => $data['name'],
                'supplier_id'     => $data['supplier_id'],
                'brand_id'        => $data['brand_id'],
                'description'     => $data['description'] ?? null,
                'cost_price'      => $data['cost_price'] ?? 0,
                'sale_price'      => $data['sale_price'],
                'is_active'       => $data['is_active'] ?? 1,
                'main_image_path' => $data['main_image_path'] ?? $product->main_image_path,
            ]);

            $product->main_image_price = $request->filled('main_image_price')
                ? (float) $data['main_image_price']
                : null;
            $product->save();

            $product->categories()->sync($data['categories']);
            $product->colors()->sync($data['colors'] ?? []);

            if (($data['size_type'] ?? null) === 'basic' && !empty($data['basic_size_id'])) {
                $product->sizes()->sync([$data['basic_size_id']]);
            } else {
                $product->sizes()->sync([]);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }

            $product->variants()->delete();

            $variants = $data['variants'] ?? [];
            foreach ($variants as $i => $variant) {
                $comb = ProductColorSizeQuantity::create([
                    'product_id'          => $product->id,
                    'color_id'            => $variant['color_id'],
                    'size_id'             => $variant['size_id'] ?? null,
                    'quantity'            => $variant['quantity'] ?? null,
                    'sku'                 => $variant['sku'] ?? null,
                    'special_price'       => $variant['special_price'] ?? null,
                    'is_active'           => $variant['is_active'] ?? 1,
                    'is_quantity_limited' => $variant['is_quantity_limited'] ?? 0,
                ]);

                if ($request->hasFile("variants.$i.images")) {
                    foreach ($request->file("variants.$i.images") as $file) {
                        $path = $file->store('products', 'public');
                        ProductImage::create([
                            'product_id' => $product->id,
                            'color_id'   => $variant['color_id'] ?? null,
                            'image_path' => $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'تم تحديث المنتج بنجاح');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Product update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['save' => 'فشل التحديث'])->withInput();
        }
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        if ($product->main_image_path) {
            Storage::disk('public')->delete($product->main_image_path);
        }

        $product->variants()->delete();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    public function deleteImage($imageId)
    {
        $image = ProductImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['message' => 'تم حذف الصورة بنجاح']);
    }

    public function setPrimaryImage($imageId)
    {
        $image = ProductImage::findOrFail($imageId);

        ProductImage::where('product_id', $image->product_id)
            ->when($image->color_id, fn($q) => $q->where('color_id', $image->color_id))
            ->update(['is_primary' => false]);

        $image->is_primary = true;
        $image->save();

        return redirect()->back()->with('success', 'تم تعيين الصورة كصورة رئيسية.');
    }
}
