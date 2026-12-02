<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    // READ: Show all tags
    public function index()
    {
        $tags = Tag::withCount('posts')->latest()->get();

        return view('tags.index', compact('tags'));
    }

    // CREATE: Show create form
    public function create()
    {
        return view('tags.create');
    }

    // CREATE: Save new tag
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
        ]);

        return redirect()->route('tags.index')
            ->with('success', 'Tag created successfully!');
    }

    // READ: Show one tag
    public function show(Tag $tag)
    {
        $tag->load('posts');

        return view('tags.show', compact('tag'));
    }

    // UPDATE: Show edit form
    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    // UPDATE: Save changes
    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'name')->ignore($tag->id),
            ],
        ]);

        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
        ]);

        return redirect()->route('tags.index')
            ->with('success', 'Tag updated successfully!');
    }

    // DELETE: Remove tag
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')
            ->with('success', 'Tag deleted successfully!');
    }
}
