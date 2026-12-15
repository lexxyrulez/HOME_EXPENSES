<?php

namespace App\Http\Controllers;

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
}
