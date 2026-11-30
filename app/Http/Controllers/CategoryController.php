<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['courses', 'teams'])->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $validated['slug'] = Category::uniqueSlug($validated['name']);
        $validated['color'] = ($validated['color'] ?? null) ?: 'indigo';

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', __('Especialización de Machine Learning creada correctamente.'));
    }

    public function show(Category $category)
    {
        $category->load(['courses', 'teams']);

        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $validated['slug'] = Category::uniqueSlug($validated['name'], $category->id);
        $validated['color'] = ($validated['color'] ?? null) ?: $category->color;
        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', __('Especialización actualizada correctamente.'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', __('Especialización eliminada correctamente.'));
    }
}
