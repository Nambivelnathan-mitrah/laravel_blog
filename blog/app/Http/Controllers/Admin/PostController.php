<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

class PostController extends Controller
{

    public function index()
    {
      //  $user = User::find(session('user_id'));
       
        $posts = Post::with('category','comments')->get();

        return view('admin.posts.index',compact('posts'));
    }

    public function overview()
{
    $posts = Post::count();
    return view('admin.overview',compact('posts'));
}


    public function create()
    {
        $categories = Category::all();

        return view('admin.posts.create',compact('categories'));
    }

    public function store(Request $request)
    {
      $user = User::find(Session::get('user_id'));

 
        Post::create([

            'title'=>$request->title,
            'description'=>$request->description,
            'category_id'=>$request->category_id,
            'user_id'=>auth()->id()

        ]);

        return redirect('/admin/posts')
        ->with('success','Post Added Successfully');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);

        $categories = Category::all();

        return view('admin.posts.edit',compact('post','categories'));
    }

    public function update(Request $request,$id)
    {
        $post = Post::findOrFail($id);

        $post->update([

            'title'=>$request->title,
            'description'=>$request->description,
            'category_id'=>$request->category_id

        ]);

        return redirect('/admin/posts')
        ->with('success','Post Updated Successfully');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        $post->delete();

        return redirect('/admin/posts')
        ->with('success','Post Deleted Successfully');
    }

    public function comments($id)
    {
        $comments = Comment::where('post_id',$id)
        ->with('user')
        ->get();

        return view('admin.posts.comments',compact('comments'));
    }


    public function show($id)
    {

        $post = Post::with('comments','category')->findOrFail($id);

        $categories = Category::all();

        $archives = Post::selectRaw('YEAR(created_at) year, MONTHNAME(created_at) month')
                ->orderBy('created_at','desc')
                ->distinct()
                ->get();

        return view('site.show',compact('post','categories','archives'));
    }
}




