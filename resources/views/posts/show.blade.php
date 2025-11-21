@extends('layouts.app')

@section('content')

<style>
    body {
        background: url('/images/landing-bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
</style>

<h1>{{ $post->title }}</h1>

<p><strong>Category:</strong> {{ $post->category->name }}</p>

<p>{{ $post->content }}</p>

<hr>

<h4 class="mt-5 mb-3 text-black">Comments</h4>

@forelse($post->comments as $comment)
    <div class="card mb-3 p-3"
         style="background: rgba(0,0,0,0.45); border-radius: 12px; backdrop-filter: blur(4px);">

        <h6 class="mb-1" style="color:#f7d774; font-weight:700;">
            {{ $comment->author_name }}
        </h6>

        <p class="mb-0" style="color:white;">
            {{ $comment->body }}
        </p>
    </div>
@empty
    <p class="text-white">No comments yet. Be the first to comment!</p>
@endforelse

<hr>

<h4 class="mt-5 mb-3 text-black">Add a Comment</h4>

<form action="{{ route('comments.store', $post->id) }}" method="POST" class="card p-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(4px); border-radius: 15px;">
    @csrf

    <div class="mb-3">
        <label class="form-label text-black">Your Name</label>
        <input type="text" name="author_name" class="form-control" placeholder="Enter your name" required>
    </div>

    <div class="mb-3">
        <label class="form-label text-white">Comment</label>
        <textarea name="body" class="form-control" rows="3" placeholder="Write your comment here..." required></textarea>
    </div>

    <button class="btn btn-warning w-100" style="border-radius: 20px;">
        Submit Comment
    </button>
</form>


@endsection
