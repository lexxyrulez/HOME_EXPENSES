<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        return view('categories.index', [
            'categories' => $request->user()->household->categories()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $household = $request->user()->household;
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense', 'saving'])],
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'name')->where('household_id', $household->id)->where('type', $request->input('type')),
            ],
        ]);

        $household->categories()->create($validated);

        return redirect()->route('categories.index')->with('status', 'Category added.');
    }

    public function edit(Request $request, Category $category): View
    {
        abort_unless($category->household_id === $request->user()->household_id, 404);

        return view('categories.edit', ['category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->household_id === $request->user()->household_id, 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'name')
                    ->where('household_id', $category->household_id)
                    ->where('type', $category->type)
                    ->ignore($category),
            ],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->household_id === $request->user()->household_id, 404);

        if ($category->transactions()->exists()) {
            return redirect()->route('categories.index')->withErrors([
                'category' => "\"{$category->name}\" still has records. Move them to another category or delete them first.",
            ]);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('status', 'Category deleted.');
    }
}
