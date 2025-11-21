<?php


namespace App\Http\Controllers;


use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class PostController extends Controller
{
public function index()
{
$posts = Post::with('category')->latest()->paginate(8);
return view('posts.index', compact('posts'));
}


public function create()
{
$categories = Category::all();
return view('posts.create', compact('categories'));
}


public function store(Request $request)
{
$data = $request->validate([
'title' => 'required|string|max:255',
'excerpt' => 'nullable|string|max:255',
'content' => 'required|string',
'category_id' => 'required|exists:categories,id',
]);


$data['slug'] = Str::slug($data['title']) . '-' . rand(100,999);


Post::create($data);


return redirect()->route('posts.index')->with('success', 'Post created.');
}


public function show(Post $post)
{
$post->load('comments');
return view('posts.show', compact('post'));
}


public function edit(Post $post)
{
$categories = Category::all();
return view('posts.edit', compact('post','categories'));
}


}
