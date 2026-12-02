
@extends('layouts.app')

@section('title', 'Manage Comments')

@section('content')

<h1 class="mb-4">Manage Comments</h1>

<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Comment</th>
                        <th>User</th>
                        <th>Post</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($comments as $comment)

                        <tr>

                            <td>{{ $comment->id }}</td>

                            <td>{{ $comment->body }}</td>

                            <td>
                                {{ $comment->user ? $comment->user->name : 'Guest' }}
                            </td>

                            <td>
                                @if ($comment->post)
                                    {{ $comment->post->title }}
                                @else
                                    Post deleted
                                @endif
                            </td>

                            <td>
                                @if ($comment->is_approved)
                                    <span class="badge bg-success">
                                        Approved
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>
                                @endif
                            </td>

                            <td>

                                @if (!$comment->is_approved)

                                    <form
                                        action="{{ route('admin.comments.approve', $comment) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-success btn-sm">
                                            Approve
                                        </button>

                                    </form>

                                @endif

                                <form
                                    action="{{ route('admin.comments.destroy', $comment) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this comment?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No comments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
