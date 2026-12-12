@extends('myblog.myblog_main')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">Users</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('myblog.users.add') }}" class="row g-3 mb-4">
            @csrf
            <div class="col-md-5">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>

            <div class="col-md-5">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit">Save user</button>
            </div>

        </form>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Blogs</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $users)
                    <tr>
                        <td>{{ $users->name }}</td>
                        <td>{{ $users->email }}</td>
                        <td>
                            <span class="bg-info-subtle px-3 py-1 rounded">
                                {{ $users->blogs_count }} {{ str('post')->plural($users->blogs_count) }}
                             </span>
                        </td>
                    </tr>
                    
                @empty
                    <tr>
                        <td colspan="3">
                            No user found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection