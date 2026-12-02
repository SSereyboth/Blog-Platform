
@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-9">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create New Post</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-1">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('posts.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Post Title</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               required>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-select">
                            <option value="">Choose category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                       {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>

                                <label class="form-check-label"
                                       for="tag{{ $tag->id }}">
                                    {{ $tag->name }}
                                </label>

                            </div>
                        @endforeach
                    </div>

                    <!-- Cover Image -->
                    <div class="mb-3">
                        <label class="form-label">Cover Image</label>

                        <input type="file"
                               name="cover_image"
                               class="form-control"
                               accept="image/*">

                        <small class="text-muted">
                            JPG, PNG, WEBP. Maximum 2MB.
                        </small>
                    </div>

                    <!-- Content -->
                    <div class="mb-3">
                        <label class="form-label">Post Content</label>

                        <textarea name="body"
                                  class="form-control"
                                  rows="8"
                                  required>{{ old('body') }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status"
                                class="form-select"
                                required>

                            <option value="draft"
                                {{ old('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ old('status') == 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn btn-primary">
                        Save Post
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
