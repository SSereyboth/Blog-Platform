
@extends('layouts.app')

@section('title', 'Tags')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Tags</h1>

    <a href="{{ route('tags.create') }}" class="btn btn-primary">
        Add Tag
    </a>

</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($tags as $tag)

                    <tr>
                        <td>{{ $tag->id }}</td>
                        <td>{{ $tag->name }}</td>
                        <td>{{ $tag->slug }}</td>

                        <td>

                            <a href="{{ route('tags.edit', $tag) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('tags.destroy', $tag) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this tag?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No tags found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
