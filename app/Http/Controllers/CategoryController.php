<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // READ: Show all categories
    public function index()
    {
        $categories = Category::withCount('posts')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    // CREATE: Show create form
    public function create()
    {
        return view('categories.create');
    }

    // CREATE: Save category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully!');
    }

    // READ: Show one category
    public function show(Category $category)
    {
        $category->load('posts');

        return view('categories.show', compact('category'));
    }

    // UPDATE: Show edit form
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // UPDATE: Save changes
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully!');
    }

    // DELETE: Remove category
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully!');
    }
}
