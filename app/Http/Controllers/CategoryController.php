<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories', ['categories' => Category::withCount('products')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return view('master-form', ['record' => new Category, 'resource' => 'categories', 'title' => 'Kategori']);
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return to_route('categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function show(Category $category)
    {
        return view('category-detail', [
            'category' => $category, 'totalStock' => $category->products()->sum('stock'),
            'products' => $category->products()->orderBy('name')->paginate(15),
        ]);
    }

    public function edit(Category $category)
    {
        return view('master-form', ['record' => $category, 'resource' => 'categories', 'title' => 'Kategori']);
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return to_route('categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (QueryException $exception) {
            if (! $category->products()->withTrashed()->exists()) {
                throw $exception;
            }

            return back()->withErrors(['category' => 'Kategori masih memiliki produk aktif atau arsip.']);
        }

        return back()->with('status', 'Kategori dihapus.');
    }
}
