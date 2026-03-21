<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

use App\Models\Category;

class CategoryController extends Controller
{

public function index()
{
$categories = Category::all();
return view('admin.categories.index',compact('categories'));
}

public function overview()
{
$categories = Category::count();
return view('admin.overview',compact('categories'));
}

public function create()
{
return view('admin.categories.create');
}


public function store(Request $request)
{
    
Category::create($request->all());
return redirect()->route('categories.index')
->with('success','Category Added');
}


public function edit($id)
{
$category=Category::find($id);
return view('admin.categories.edit',compact('category'));
}


public function update(Request $request,$id)
{
$category=Category::find($id);
$category->update($request->all());
return redirect()->route('categories.index')
->with('success','Category Updated');
}


public function destroy($id)
{
Category::destroy($id);
return redirect()->route('categories.index')
->with('success','Category Deleted');
}

public function storeAjax(Request $request)
{
    $category = Category::create([
        'name' => $request->name
    ]);

    $categories = Category::pluck('name', 'id');
    return response()->json([
        'items' => $categories
    ]);
}
}



