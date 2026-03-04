@extends('layouts.app')
@section('content')
@section('title')
    All Posts
@endsection
    <div class="mt-5">
        <div class="text-center">
        <a href="{{ route('posts.create') }}"><button type="button" class="btn btn-success">Create new post</button></a> 
        </div>

    </div>
    



    <!-- table -->
    <div class="mt-4">
        <table class="table">

            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Posted by</th>
                <th scope="col">Created at</th>
                <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($posts as $post)
                <tr>
                <th scope="row">{{ $post->id }}</th>
                <td>{{ $post->title }}</td>
                <td>{{ $post->user ? $post->user->name : 'No user found' }}</td>
                <td>{{ $post->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('posts.show', $post->id )}}"><button type="button" class="btn btn-info">View</button></a>
                    <a href="{{ route('posts.edit', $post['id'] )}}"><button type="button" class="btn btn-primary">Edit</button></a>
                    <!-- <a href="{{ route('posts.destroy', $post['id'] )}}"><button type="button" class="btn btn-danger">Delete</button></a> -->

                    <form style="display: inline;" action="{{ route('posts.destroy', $post['id'] )}}" method="POST" onclick="return confirm('Are you sure you want to delete this post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
                </tr>
                @endforeach
             
            </tbody>
        </table>
    </div>
@endsection
 