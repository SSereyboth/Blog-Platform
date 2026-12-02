
@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-9">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Post</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-1">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('posts.update', $post) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Post Title</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $post->title) }}"
                               required>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-select">

                            <option value="">Choose category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Tags -->
                    <div class="mb-3">
                        <label class="form-label">Tags</label>

                        @foreach ($tags as $tag)

                            <div class="form-check">

                                <input type="checkbox"
                                       name="tags[]"
                                       value="{{ $tag->id }}"
                                       class="form-check-input"
                                       id="tag{{ $tag->id }}"
                                       {{ in_array($tag->id, old('tags', $post->tags->pluck('id')->toArray())) ? 'checked' : '' }}>

                                <label class="form-check-label"
                                       for="tag{{ $tag->id }}">
                                    {{ $tag->name }}
                                </label>

                            </div>

                        @endforeach
                    </div>

                    <!-- Current Image -->
                    <div class="mb-3">

                        <label class="form-label">Current Cover Image</label>

                        @if ($post->cover_image)

                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $post->cover_image) }}"
                                     alt="Current cover image"
                                     class="img-thumbnail"
                                     style="max-width: 250px;">
                            </div>

                        @else

                            <p class="text-muted">No cover image available.</p>

                        @endif

                        <label class="form-label">Choose New Image</label>

                        <input type="file"
                               name="cover_image"
                               class="form-control"
                               accept="image/*">

                        <small class="text-muted">
                            Leave empty to keep the current image.
                        </small>

                    </div>

                    <!-- Content -->
                    <div class="mb-3">
                        <label class="form-label">Post Content</label>

                        <textarea name="body"
                                  class="form-control"
                                  rows="8"
                                  required>{{ old('body', $post->body) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status"
                                class="form-select"
                                required>

                            <option value="draft"
                                {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn btn-primary">
                        Update Post
                    </button>

                    <a href="{{ route('posts.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
