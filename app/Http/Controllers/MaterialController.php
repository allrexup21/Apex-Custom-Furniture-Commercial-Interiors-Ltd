<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $r)
    {
        $materials = Material::when($r->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('materials.index', compact('materials'));
    }

    public function store(Request $r)
    {
        Material::create($this->valid($r));

        return back()->with('ok', 'Material added.');
    }

    public function update(Request $r, Material $material)
    {
        $material->update($this->valid($r));

        return back()->with('ok', 'Saved.');
    }

    public function destroy(Material $material)
    {
        $material->delete(); // products keep existing; their material_id becomes null

        return back()->with('ok', 'Deleted.');
    }

    private function valid(Request $r): array
    {
        return $r->validate(['name' => 'required|string|max:255', 'unit' => 'required|string|max:20', 'stock' => 'required|numeric|min:0', 'reorder_level' => 'required|numeric|min:0']);
    }
}
