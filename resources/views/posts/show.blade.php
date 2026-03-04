@extends('layouts.app')
@section('content')
@section('title')
    Show Post {{ $post['id'] }}
@endsection
    <div class="card">
        <h5 class="card-header">Post Info </h5>
        <div class="card-body">
            <h5 class="card-title">Title: {{ $post->title }}</h5>
            <p class="card-text">description: {{ $post->description }}</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
        </div>
    </div>

    <div class="mt-4">
    <div class="card" >
        <h5 class="card-header">Post Created Info </h5>
        <div class="card-body">
            <h5 class="card-title">Posted by: {{ $post->user ? $post->user->name : 'No user found' }}</h5>
            <h5 class="card-title">Email: {{ $post->user ? $post->user->email : 'No email found' }}</h5>
            <p class="card-text">Created at: {{ $post->created_at }}</p>
        </div>
    </div>
    </div> 

@endsection
    


   
