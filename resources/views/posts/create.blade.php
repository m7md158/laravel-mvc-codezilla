@extends('layouts.app')

@section('title')
    Create Post
@endsection


@section('content')
    <h1>Create Post</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="Title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" aria-describedby="Title" value="{{ old('title') }}">
        </div>
        <div class="mb-3">
            <label for="Description" class="form-label">Description</label>
            <input type="text" class="form-control" name ="description" aria-describedby="Description" value="{{ old('description') }}">
        </div>
        <div class="mb-3">
            <label for="Posted by" class="form-label">Posted by</label>
            <select class="form-control" name="posted_by">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
             
            </select>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>

@endsection