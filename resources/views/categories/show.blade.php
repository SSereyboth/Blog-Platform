
<!DOCTYPE html>
<html>
<head>
    <title>Category Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>{{ $category->name }}</h1>

    <p>
        Description:
        {{ $category->description ?? 'No description' }}
    </p>

    <h3>Posts in this category</h3>

    <ul class="list-group mb-3">
        @forelse ($category->posts as $post)
            <li class="list-group-item">
                {{ $post->title }}
            </li>
        @empty
            <li class="list-group-item">
                No posts in this category.
            </li>
        @endforelse
    </ul>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">
        Back to Categories
    </a>

</div>

</body>
</html>
