
@extends('layouts.app')

@section('title', 'Edit Tag')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Tag</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('tags.update', $tag) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Tag Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $tag->name) }}"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Tag
                    </button>

                    <a href="{{ route('tags.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
