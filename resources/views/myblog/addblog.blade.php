@extends('myblog.myblog_main')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">Create blog</h3>

        <form method="POST" action="{{ route('myblog.blogs.add') }}">
            @csrf

            <div class="col-12 mb-3">
                <label for="validationCustom05" class="form-label">Author</label>
                <select class="form-select" aria-label="Default select example" name="author">
                    <option value="" selected disabled hidden>Pumili ng author...</option>
                    @forelse($users as $users)
                        <option value="{{ $users->user_id }}"> {{ $users->name }} </option>
                    
                    @empty
                        <option value="" selected hidden>No user found</option>
                    @endforelse
                </select>
            </div>

            <div class="col-12 mb-3">
                <label for="validationCustom02" class="form-label">Title</label>
                <input type="text" class="form-control" id="validationCustom02" name ="title" placeholder="Isulat dito ang title ng blog..." required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>

            <div class="col-12 mb-3">
                <label for="validationCustom02" class="form-label">Description</label>
                <input type="text" class="form-control" id="validationCustom02" name ="description" placeholder="Isulat dito ang description ng blog..." required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>

            <div class="col-12 mb-3">
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Body</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="body" placeholder="Isulat dito ang content ng blog..."></textarea>
                </div>

            <div class="col-12 mb-3">
                <button class="btn btn-primary" type="submit">Publish blog</button>
            </div>
        </form>
    </div>
@endsection