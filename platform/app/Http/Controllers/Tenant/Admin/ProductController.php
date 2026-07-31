<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\Media\CloudinaryMediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        private readonly CloudinaryMediaService $cloudinaryMediaService
    ) {
    }

    public function index()
    {
        $tenant = tenant();

        $products = Product::query()
            ->where('tenant_id', $tenant->id)
            ->with('category')
            ->orderBy('sort_order')
            ->get();

        $categories = Category::query()
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('tenant.admin.products.index', compact('tenant', 'products', 'categories'));
    }

    public function store(Request $request)
    {
        $tenant = tenant();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'integer'],
            'image_url' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $categoryId = null;
        if (! empty($validated['category_id'])) {
            $category = Category::query()
                ->where('tenant_id', $tenant->id)
                ->where('id', $validated['category_id'])
                ->first();
            $categoryId = $category?->id;
        }

        $finalImageUrl = $validated['image_url'] ?? null;

        if ($request->hasFile('image_file')) {
            $finalImageUrl = $this->cloudinaryMediaService->uploadLocalFile(
                $request->file('image_file'),
                'tenants/' . $tenant->slug . '/products',
                true,
                'image_file'
            ) ?? $finalImageUrl;
        }

        $nextOrder = Product::query()
            ->where('tenant_id', $tenant->id)
            ->max('sort_order');

        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $categoryId,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'] . '-' . Str::random(4)),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock_qty' => $validated['stock_qty'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'image_url' => $finalImageUrl,
            'is_active' => true,
            'sort_order' => ((int) $nextOrder) + 1,
        ]);

        return back()->with('status', 'Товар добавлен.');
    }

    public function update(Request $request, Product $product)
    {
        $tenant = tenant();
        abort_unless((int) $product->tenant_id === (int) $tenant->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'integer'],
            'image_url' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $categoryId = null;
        if (! empty($validated['category_id'])) {
            $category = Category::query()
                ->where('tenant_id', $tenant->id)
                ->where('id', $validated['category_id'])
                ->first();
            $categoryId = $category?->id;
        }

        $finalImageUrl = $validated['image_url'] ?? $product->image_url;

        if ($request->hasFile('image_file')) {
            $finalImageUrl = $this->cloudinaryMediaService->uploadLocalFile(
                $request->file('image_file'),
                'tenants/' . $tenant->slug . '/products',
                true,
                'image_file'
            ) ?? $finalImageUrl;
        }

        $product->update([
            'category_id' => $categoryId,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock_qty' => $validated['stock_qty'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'image_url' => $finalImageUrl,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('status', 'Товар обновлен.');
    }

    public function destroy(Product $product)
    {
        $tenant = tenant();
        abort_unless((int) $product->tenant_id === (int) $tenant->id, 404);

        $product->delete();

        return back()->with('status', 'Товар удален.');
    }
}
