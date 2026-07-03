<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialTransaction\StoreMaterialTransactionRequest;
use App\Http\Requests\MaterialTransaction\UpdateMaterialTransactionRequest;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaterialTransactionController extends Controller
{
    /**
     * Display all transactions.
     */
    public function index(): View
    {
        $query = MaterialTransaction::with(['material.category']);

        // Filter by category

        // we can also use querybuilder for filtering and searching but for now we will use the simple way
        if (request()->filled('category_id')) {

            $query->whereHas('material', function ($query) {

                $query->where('category_id', request('category_id'));
            });
        }

        // Filter by material
        if (request()->filled('material_id')) {
            $query->where('material_id', request('material_id'));
        }

        // Search by material name
        if (request()->filled('search')) {
            $query->whereHas('material', function ($query) {
                $query->where('name', 'like', '%' . request('search') . '%');
            });
        }

        $transactions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $materials = Material::with('category')
            ->orderBy('name')
            ->get();

        return view('material-transactions.index', compact('transactions', 'categories', 'materials'));
    }

    /**
     * Show create transaction form.
     */
    public function create(): View
    {
        $materials = Material::with('category')
            ->orderBy('name')
            ->get();

        return view('material-transactions.create', compact('materials'));
    }

    /**
     * Store transaction.
     */
    public function store(StoreMaterialTransactionRequest $request): RedirectResponse
    {
        MaterialTransaction::create($request->validated());

        return redirect()
            ->route('material-transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(MaterialTransaction $materialTransaction): View
    {
        $materials = Material::with('category')
            ->orderBy('name')
            ->get();

        return view('material-transactions.edit', compact('materialTransaction', 'materials'));
    }

    /**
     * Update transaction.
     */
    public function update(UpdateMaterialTransactionRequest $request, MaterialTransaction $materialTransaction): RedirectResponse
    {

        $materialTransaction->update($request->validated());

        return redirect()
            ->route('material-transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Soft delete transaction.
     */
    public function destroy(MaterialTransaction $materialTransaction): RedirectResponse
    {
        $materialTransaction->delete();

        return redirect()
            ->route('material-transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}
