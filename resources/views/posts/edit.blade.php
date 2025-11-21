@extends('layouts.app')

@section('content')
<h1>Edit Post</h1>

<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $post->title }}">
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <input type="text" name="excerpt" class="form-control" value="{{ $post->excerpt }}">
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5">{{ $post->content }}</textarea>
    </div>

    <div class="mb-3">
        <label>Select Category</label>
        <select name="category_id" class="form-control">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}"
                    @if($cat->id == $post->category_id) selected @endif>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-warning">Save Changes</button>
</form>
@endsection
