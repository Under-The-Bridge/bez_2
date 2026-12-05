<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(){
        $posts = Post::all();
        return view('index',compact('posts'));
    }
    public function reg(){
        return view('reg');
    }
    public function auth(){
        return view('auth');
    }
    public function add_post(){
        return view('add_post');
    }
    public function create_post(Request $request){
        $validate = $request->validate([
            "title" => "string|required|min:5",
            "desc" => "string|required|min:5",
        ]);
        $validate['user_id'] = Auth::id();
        Post::create($validate);
        return redirect('/');
    }
    public function delete($id){
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/');
    }
}
