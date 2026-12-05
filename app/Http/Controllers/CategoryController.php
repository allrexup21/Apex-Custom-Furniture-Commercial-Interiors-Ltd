<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index() { return view('categories.index', ['categories' => Category::withCount('products')->orderBy('name')->get()]); }

    public function store(Request $r)
    {
        Category::create($r->validate(['name' => 'required|unique:categories', 'description' => 'nullable|string|max:255']));

        return back()->with('ok', 'Category added.');
    }

    public function update(Request $r, Category $category)
    {
        $category->update($r->validate(['name' => ['required', Rule::unique('categories')->ignore($category->id)], 'description' => 'nullable|string|max:255']));

        return back()->with('ok', 'Saved.');
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (QueryException) {
            return back()->withErrors('Category still has products.');
        }

        return back()->with('ok', 'Deleted.');
    }
}
