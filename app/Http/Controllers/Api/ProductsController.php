<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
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

        return ProductResource::collection($products);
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

        $product = Product::create($data);

        return response()->json($product, 201);
    }

    public function show(string $id)
    {
        $data = Product::with('category')->findOrFail($id);

        return response()->json(['data' => $data], 200);
        // return new ProductResource(Product::with('category')->findOrFail($id));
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

        return response()->json($product);
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
