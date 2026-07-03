<?php

namespace App\Http\Controllers;

use App\Http\Requests\Material\StoreMaterialRequest;
use App\Http\Requests\Material\UpdateMaterialRequest;
use App\Models\Category;
use App\Models\Material;
use App\Services\MaterialTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function __construct(private MaterialTransactionService $materialTransactionService)
    {
    }
    /**
     * Display all materials.
     */

    public function index(): View
    {
        $query = Material::with(['category', 'materialTransactions']);

        // Filter by category
        // we can also use querybuilder for filtering and searching but for now we will use the simple way
        if (request()->filled('category_id')) {

            $query->where('category_id', request('category_id'));
        }

        // Search by material name
        if (request()->filled('search')) {

            $query->where('name', 'like', '%' . request('search') . '%');
        }

        $materials = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        foreach ($materials as $material) {

            $material->current_balance = $this
                ->materialTransactionService
                ->calculateCurrentBalance($material);
        }

        $categories = Category::orderBy('name')->get();

        $allMaterials = Material::orderBy('name')->get();

        return view('materials.index', compact('materials', 'categories', 'allMaterials'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.create', compact('categories'));
    }

    /**
     * Store material.
     */
    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        Material::create($request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Material $material): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.edit', compact('material', 'categories'));
    }

    /**
     * Update material.
     */
    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {

        $material->update($request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material updated successfully.');
    }

    /**
     * Delete material.
     */
    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material deleted successfully.');
    }
}
