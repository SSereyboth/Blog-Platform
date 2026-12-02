
<!DOCTYPE html>
<html>
<head>
    <title>Tag Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Tag: {{ $tag->name }}</h1>

    <h3>Posts using this tag</h3>

    <ul class="list-group mb-3">

        @forelse ($tag->posts as $post)
            <li class="list-group-item">
                {{ $post->title }}
            </li>
        @empty
            <li class="list-group-item">
                No posts use this tag yet.
            </li>
        @endforelse

    </ul>

    <a href="{{ route('tags.index') }}"
       class="btn btn-secondary">
        Back to Tags
    </a>

</div>

</body>
</html>
