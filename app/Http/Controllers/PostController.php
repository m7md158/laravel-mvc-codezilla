<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
class PostController extends Controller
{
    public function index(){
        
        //  select * from posts
        $postsFromDB = Post::all();

        return view('posts.index', ['posts' => $postsFromDB]);
            

    }

    public function show(Post $post){
        //  select * from posts where id = $postId
        // $singlePost = Post::find($postId);
        
        // $singlePost = Post::where('id', $postId)->first();

        // $singlePost = Post::where('id', $postId)->get();  // collection of objects
        // if (is_null($singlePost)){
        //     return to_route('posts.index');
        // }

        // $singlePost = Post::findOrFail($postId);


        return view('posts.show', ['post' => $post]);

    }
    public function create(){

        //  select * from users
        $usersFromDB = User::all();
        return view('posts.create', ['users' => $usersFromDB]);
    }

    //  validation rules will be written in store method

    public function store(Request $request){
        $data = $request->all();
        // 1. get the user data
        // $data = request();
        // dd($request->title, $request->all());

        $title = $request->title;
        $description = $request->description;
        $posted_by = $request->posted_by;

        // dd($data, $title, $description, $posted_by);

        // 2. store the data in the database
        // $post = new Post;
        // $post->title = $title;
        // $post->description = $description;
        // $post->posted_by = $posted_by;
        // $post->save();

        //  validation rules will be written in store method
        $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|max:255|min:3',
            'posted_by' => 'required|exists:users,id',
        ]);

        Post::create([
            'title' => $title,
            'description' => $description,
            'user_id' => $posted_by,
        ]);
        

        return to_route('posts.index');
    }

    public function edit(Post $post){
        $userFromDB = User::all();

        return view('posts.edit', ['post' => $post, 'users' => $userFromDB]);
    }

    public function update(Request $request, $postId){

        $data = $request->all();
        $title = $request->title;
        $description = $request->description;
        $posted_by = $request->posted_by;

        // dd($data, $title, $description, $posted_by);

        // 2. store the data in the database
        $postFromDB = Post::find($postId);

        $postFromDB->update([
            'title' => $title,
            'description' => $description,
            'user_id' => $posted_by,
        ]);

        // 3. redirect to the posts single post

        return to_route('posts.show', $postId);
    }
    public function destroy(Post $post){
        // 1. delete the data from the database
        // $post = Post::find($postId);
        $post->delete();
        // Post::where('title', 'php')->delete();  // delete all posts with title php

        // 2. redirect to the posts index page

        return to_route('posts.index');
    }
}
