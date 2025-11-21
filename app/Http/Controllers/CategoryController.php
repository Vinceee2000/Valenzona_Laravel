<?php


namespace App\Http\Controllers;


use App\Models\Category;


class CategoryController extends Controller
{
public function index()
{
$categories = Category::withCount('posts')->get();
return view('categories.index', compact('categories'));
}


public function show(Category $category)
{
$category->load('posts');
return view('posts.index', ['posts' => $category->posts()->paginate(8)]);
}
}
