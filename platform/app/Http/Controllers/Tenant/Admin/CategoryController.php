<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $tenant = tenant();

        $categories = Category::query()
            ->where('tenant_id', $tenant->id)
            ->orderBy('sort_order')
            ->get();

        return view('tenant.admin.categories.index', compact('tenant', 'categories'));
    }

    public function store(Request $request)
    {
        $tenant = tenant();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $nextOrder = Category::query()
            ->where('tenant_id', $tenant->id)
            ->max('sort_order');

        Category::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => true,
            'sort_order' => ((int) $nextOrder) + 1,
        ]);

        return back()->with('status', 'Категория добавлена.');
    }

    public function update(Request $request, Category $category)
    {
        $tenant = tenant();
        abort_unless((int) $category->tenant_id === (int) $tenant->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('status', 'Категория обновлена.');
    }

    public function destroy(Category $category)
    {
        $tenant = tenant();
        abort_unless((int) $category->tenant_id === (int) $tenant->id, 404);

        $category->delete();

        return back()->with('status', 'Категория удалена.');
    }
}
