<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Comment::create([
            'author_name' => $data['author_name'],
            'body' => $data['body'],
            'post_id' => $post->id,
            'approved' => 1 // make comment visible immediately
        ]);

        return back()->with('success', 'Comment added successfully!');
    }
}
