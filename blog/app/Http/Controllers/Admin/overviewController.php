<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;


class overviewController extends Controller
{


public function overview()
{
    $posts = Post::count();
    $categories = Category::count();
    $comments = Comment::count();

    return view('admin.overview', compact(
        'posts',
        'categories',
        'comments'
    ));
}
    
}


