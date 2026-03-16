<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
{

$posts = Post::latest()->get();

$categories = Category::all();

$archives = Post::selectRaw('YEAR(created_at) year, MONTHNAME(created_at) month')
->groupBy('year','month')
->get();

return view('site.home',
compact('posts','categories','archives'));

}


}
