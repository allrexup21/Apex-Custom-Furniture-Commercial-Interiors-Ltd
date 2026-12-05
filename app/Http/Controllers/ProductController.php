<?php

namespace App\Http\Controllers;

use App\Models\{Category, Material, Product};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        return view('products.index', [
            'products' => Product::with(['category', 'material'])
                ->when($r->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
                ->orderBy('name')->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'materials' => Material::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r)
    {
        Product::create($this->valid($r));

        return back()->with('ok', 'Product added.');
    }

    public function update(Request $r, Product $product)
    {
        $product->update($this->valid($r));

        return back()->with('ok', 'Saved.');
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
        } catch (QueryException) {
            return back()->withErrors('Product is used by orders.');
        }

        return back()->with('ok', 'Deleted.');
    }

    private function valid(Request $r): array
    {
        return array_merge($r->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'material_id' => 'nullable|exists:materials,id',
            'price' => 'required|numeric|min:0',
            'material_per_unit' => 'nullable|numeric|min:0',
        ]), ['material_per_unit' => $r->material_per_unit ?: 0]);
    }
}
