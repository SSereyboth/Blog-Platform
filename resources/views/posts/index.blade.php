
@extends('layouts.app')

@section('title', 'All Posts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>All Posts</h1>

    @if (in_array(auth()->user()->role, ['author', 'admin']))
        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            Create New Post
        </a>
    @endif
</div>

<!-- Search -->
<div class="mb-4">
    <input
        type="text"
        id="search"
        class="form-control"
        placeholder="Search posts by title or content..."
    >
</div>

<!-- Search Results -->
<div id="search-results"></div>

<!-- Original Posts -->
<div id="all-posts">

    <div class="row">

        @forelse ($posts as $post)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card h-100">

                    @if ($post->cover_image)
                        <img
                            src="{{ asset('storage/' . $post->cover_image) }}"
                            class="card-img-top"
                            style="height: 200px; object-fit: cover;"
                            alt="Post cover"
                        >
                    @endif

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $post->title }}
                        </h5>

                        <p class="text-muted">
                            By {{ $post->user->name }}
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

                        <a href="{{ route('posts.show', $post) }}"
                           class="btn btn-primary">
                            View Post
                        </a>

                        @if (
                            auth()->user()->role === 'admin' ||
                            $post->user_id === auth()->id()
                        )

                            <a href="{{ route('posts.edit', $post) }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form
                                action="{{ route('posts.destroy', $post) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this post?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </form>

                        @endif

                    </div>
                </div>

            </div>

        @empty

            <p>No posts available.</p>

        @endforelse

    </div>

</div>


<!-- AJAX Search -->
<script>
    const searchInput = document.getElementById('search');
    const searchResults = document.getElementById('search-results');
    const allPosts = document.getElementById('all-posts');

    searchInput.addEventListener('input', function () {

        const search = this.value;

        if (search.trim() === '') {
            searchResults.innerHTML = '';
            allPosts.style.display = 'block';
            return;
        }

        fetch("{{ route('posts.search') }}?search=" + encodeURIComponent(search))
            .then(response => response.json())
            .then(posts => {

                allPosts.style.display = 'none';
                searchResults.innerHTML = '';

                if (posts.length === 0) {
                    searchResults.textContent = 'No posts found.';
                    return;
                }

                posts.forEach(post => {

                    const card = document.createElement('div');
                    card.className = 'card mb-3';

                    const body = document.createElement('div');
                    body.className = 'card-body';

                    const title = document.createElement('h5');
                    title.textContent = post.title;

                    const author = document.createElement('p');
                    author.textContent = 'Author: ' + post.author;

                    const category = document.createElement('p');
                    category.textContent = 'Category: ' + post.category;

                    const status = document.createElement('p');
                    status.textContent = 'Status: ' + post.status;

                    const link = document.createElement('a');
                    link.href = post.url;
                    link.textContent = 'View Post';
                    link.className = 'btn btn-primary';

                    body.appendChild(title);
                    body.appendChild(author);
                    body.appendChild(category);
                    body.appendChild(status);
                    body.appendChild(link);

                    card.appendChild(body);
                    searchResults.appendChild(card);

                });

            })
            .catch(error => {
                console.error('Search error:', error);
                searchResults.textContent = 'Unable to search posts.';
            });

    });
</script>

@endsection
