<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $request->user()->expenseCategories()
            ->withCount('expenses')
            ->orderBy('name')
            ->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:7',
        ]);

        $validated['user_id'] = $request->user()->id;
        ExpenseCategory::create($validated);

        return redirect()->route('categories.index')
            ->with('success', __('modules.categories.flash_created'));
    }

    public function edit(ExpenseCategory $category)
    {
        Gate::authorize('update', $category);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, ExpenseCategory $category)
    {
        Gate::authorize('update', $category);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:7',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', __('modules.categories.flash_updated'));
    }

    public function destroy(ExpenseCategory $category)
    {
        Gate::authorize('delete', $category);

        if ($category->expenses()->count() > 0) {
            return back()->with('error', __('modules.categories.flash_in_use'));
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', __('modules.categories.flash_deleted'));
    }
}
