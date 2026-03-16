<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;

use App\Models\Post;

class CommentController extends Controller
{

    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required',
            'email' => 'required|email',
            'comment' => 'required'

        ]);

        Comment::create([

            'post_id' => $request->post_id,
            'name' => $request->name,
            'email' => $request->email,
            'website' => $request->website,
            'comment' => $request->comment

        ]);

        return back()->with('success','Comment added successfully');
    }


       public function show($id)
    {
        $post = Post::with('comments.user')->findOrFail($id);
        return view('admin.comments.index', compact('post'));
    }


       public function edit($id)
    {
        $comment = Comment::findOrFail($id);
        return view('admin.comments.edit',compact('comment'));
    }

    public function update(Request $request,$id)
    {
        $comment = Comment::findOrFail($id);

        $comment -> update([

            'comment' => $request->comment
        ]);

        return redirect('/admin/posts/')
        ->with('success','Comment Updated Successfully');
    }

    
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        $comment->delete();

        return redirect('/admin/posts')
        ->with('success','Comment Deleted Successfully');
    }


}