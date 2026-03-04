@extends('layouts.app')

@section('title')
Edit Post {{ $post->id }}
@endsection


@section('content')
    <h1>Edit Post {{ $post->id }}</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="Title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" aria-describedby="Title" value="{{ $post->title }}">
        </div>
        <div class="mb-3">
            <label for="Description" class="form-label">Description</label>
            <input type="text" class="form-control" name ="description" aria-describedby="Description" value="{{ $post->description }}">
        </div>
        <div class="mb-3">
            <label for="Posted by" class="form-label">Posted by</label>
            <select class="form-control" name="posted_by">
                @foreach ($users as $user)
                    <!-- <option @if($user->id == $post->user_id) selected @endif value="{{ $user->id }}">{{ $user->name }}</option> -->
                    <option @selected($post->user_id == $user->id) value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
             
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>

@endsection