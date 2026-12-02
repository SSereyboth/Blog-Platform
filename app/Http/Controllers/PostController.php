<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Show all posts
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->latest()
            ->get();

        return view('posts.index', compact('posts'));
    }

    // Show create form
    public function create()
    {
        
        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.create', compact('categories', 'tags'));
    }
    

    // Save new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,published',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post = Post::create([
            
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'body' => $request->body,
            'status' => $request->status,
            'published_at' => $request->status === 'published'
                ? now()
                : null,
        
        ]);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')
                            ->store('posts', 'public');

            $post->cover_image = $path;
            $post->save();
        }
        

        $post->tags()->sync($request->tags ?? []);

        return redirect('/posts')
            ->with('success', 'Post created successfully!');
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $posts = Post::with(['user', 'category'])
            ->where(function ($query) use ($search) {

                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");

            })
            ->latest()
            ->get();

        $results = [];

        foreach ($posts as $post) {
            $results[] = [
                'title' => $post->title,
                'author' => $post->user->name,
                'category' => $post->category
                    ? $post->category->name
                    : 'No Category',
                'status' => $post->status,
                'url' => route('posts.show', $post),
            ];
        }

        return response()->json($results);
    }

    // Show edit form
    public function edit(Post $post)
    {
        $this->authorizePost($post);

        $categories = Category::all();
        $tags = Tag::all();

        $post->load('tags');

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    // Update post
    public function update(Request $request, Post $post)
    {
        $this->authorizePost($post);

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,published',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post->update([
            
            'category_id' => $request->category_id,
            'title' => $request->title,
            'body' => $request->body,
            'status' => $request->status,
            'published_at' => $request->status === 'published'
                ? ($post->published_at ?? now())
                : null,
            // 'tags' => 'nullable|array',
            // 'tags.*' => 'exists:tags,id',
        ]);

        if ($request->hasFile('cover_image')) {

            // Delete the old image
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }

            // Upload the new image
            $path = $request->file('cover_image')
                            ->store('posts', 'public');

            // Save new image path
            $post->cover_image = $path;
            $post->save();
        }

        $post->tags()->sync($request->tags ?? []);

        return redirect('/posts')
            ->with('success', 'Post updated successfully!');
    }

    // Delete post
    public function destroy(Post $post)
    {
        $this->authorizePost($post);

        $post->delete();

        return redirect('/posts')
            ->with('success', 'Post deleted successfully!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'category', 'tags', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    
    // Check whether user can manage this post
    private function authorizePost(Post $post): void
    {
        if (Auth::user()->role !== 'admin'
            && $post->user_id !== Auth::id()) {
            abort(403, 'You cannot manage this post.');
        }
    }
}
