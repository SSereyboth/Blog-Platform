
@extends('layouts.app')

@section('title', $post->title)

@section('content')

<div class="row justify-content-center">
    <div class="col-md-9">

        <!-- Post Content -->
        <div class="card shadow-sm mb-4">

            @if ($post->cover_image)
                <img
                    src="{{ asset('storage/' . $post->cover_image) }}"
                    class="card-img-top"
                    alt="Post cover"
                    style="max-height: 450px; object-fit: cover;"
                >
            @endif

            <div class="card-body">

                <h1 class="mb-3">{{ $post->title }}</h1>

                <p class="text-muted">
                    Written by {{ $post->user->name }}
                </p>

                <p>
                    Category:
                    {{ $post->category ? $post->category->name : 'No Category' }}
                </p>

                <p>
                    Status:
                    <span class="badge bg-info">
                        {{ $post->status }}
                    </span>
                </p>

                @if ($post->tags->count() > 0)
                    <p>
                        Tags:
                        @foreach ($post->tags as $tag)
                            <span class="badge bg-secondary">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </p>
                @endif

                <hr>

                <div style="white-space: pre-line;">
                    {{ $post->body }}
                </div>

                @if (
                    auth()->user()->role === 'admin' ||
                    $post->user_id === auth()->id()
                )
                    <hr>

                    <a href="{{ route('posts.edit', $post) }}"
                       class="btn btn-warning">
                        Edit Post
                    </a>
                @endif

                <a href="{{ route('posts.index') }}"
                   class="btn btn-secondary">
                    Back to Posts
                </a>

            </div>
        </div>


        <!-- Comments Section -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Comments</h4>
            </div>

            <div class="card-body">

                @forelse ($post->comments->where('is_approved', true) as $comment)

                    <div class="border rounded p-3 mb-3">

                        <strong>
                            {{ $comment->user ? $comment->user->name : 'Guest' }}
                        </strong>

                        <p class="mb-0 mt-2">
                            {{ $comment->body }}
                        </p>

                    </div>

                @empty

                    <p class="text-muted">
                        No approved comments yet.
                    </p>

                @endforelse

            </div>
        </div>


        <!-- Add Comment -->
        <div class="card shadow-sm">

            <div class="card-header">
                <h4 class="mb-0">Write a Comment</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-1">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('comments.store', $post) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <textarea
                            name="body"
                            class="form-control"
                            rows="4"
                            placeholder="Write your comment here..."
                            required>{{ old('body') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit Comment
                    </button>

                </form>

                <small class="text-muted d-block mt-2">
                    Your comment will appear after administrator approval.
                </small>

            </div>
        </div>

    </div>
</div>

@endsection
