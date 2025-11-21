@extends('layouts.app')

@section('content')
<h1>Create a New Post</h1>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Summary (optional)</label>
        <input type="text" name="excerpt" class="form-control">
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>

    <div class="mb-3">
        <label>Select Category</label>
        <select name="category_id" class="form-control">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Create Post</button>
</form>
@endsection
