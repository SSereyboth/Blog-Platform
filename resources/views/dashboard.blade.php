
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h1>Welcome, {{ auth()->user()->name }}!</h1>
    <p class="text-muted">
        You are logged in as
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>.
    </p>
</div>

<div class="row g-4">

    <!-- Browse Posts -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Browse Posts</h5>
                <p class="card-text">
                    View and read blog posts.
                </p>
                <a href="{{ route('posts.index') }}"
                   class="btn btn-primary">
                    View Posts
                </a>
            </div>
        </div>
    </div>

    <!-- Create Post: Author and Admin -->
    @if (in_array(auth()->user()->role, ['author', 'admin']))
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Create Post</h5>
                    <p class="card-text">
                        Write and publish a new blog post.
                    </p>
                    <a href="{{ route('posts.create') }}"
                       class="btn btn-success">
                        Create Post
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Admin Features -->
    @if (auth()->user()->role === 'admin')

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <p class="card-text">
                        Manage blog post categories.
                    </p>
                    <a href="{{ route('categories.index') }}"
                       class="btn btn-dark">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Tags</h5>
                    <p class="card-text">
                        Manage blog post tags.
                    </p>
                    <a href="{{ route('tags.index') }}"
                       class="btn btn-dark">
                        Manage Tags
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Comments</h5>
                    <p class="card-text">
                        Review, approve, or delete comments.
                    </p>
                    <a href="{{ route('admin.comments.index') }}"
                       class="btn btn-warning">
                        Manage Comments
                    </a>
                </div>
            </div>
        </div>

    @endif

</div>

@endsection
