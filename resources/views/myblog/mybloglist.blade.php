@extends('myblog.myblog_main')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">Blogs</h3>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col">Author</th>
                    <th scope="col">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blogs)
                    <tr>
                        <td>{{ $blogs->title }}</td>
                        <td>{{ $blogs->description }}</td>
                        <td>{{ $blogs->user?->name }}</td>
                        <td>{{ $blogs->created_at->format('M j, Y') }}</td>
                    </tr>

                 @empty
                    <tr>
                        <td colspan="4">
                            No blog found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection