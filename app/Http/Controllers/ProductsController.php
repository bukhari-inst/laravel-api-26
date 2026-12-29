<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 10), 50);
        $search = $request->input('search', $request->input('q', $request->input('keyword')));

        $products = Product::query()
            ->with('category')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return view('products.index', compact('products', 'search'));
    }

    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sku' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if (empty($data['sku'])) {
            $data['sku'] = strtoupper(substr(md5(uniqid()), 0, 10));
        }

        Product::create($data);

        return redirect()->route('web.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sku' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if (empty($data['sku'])) {
            $data['sku'] = $product->sku;
        }

        $product->update($data);

        return redirect()->route('web.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('web.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
