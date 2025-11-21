@extends('layouts.app')

@section('content')

<style>
    body {
        background: url('/images/landing-bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
</style>

<div class="container py-5">

    <h2 class="text-center mb-4"
        style="font-weight:700; color:#f7d774;">
        All Travel Posts
    </h2>


    @if($posts->count())
        <div class="row g-4">

            @foreach($posts as $post)
                <div class="col-md-4">
                    <div class="card shadow-lg border-0" style="border-radius:15px;">
                        <div class="card-body">
                            <h5 class="card-title" style="color:#f4b942;">{{ $post->title }}</h5>
                            <p class="card-text text-muted">{{ $post->excerpt }}</p>

                            <a href="{{ route('posts.show', $post->id) }}"
                               class="btn btn-dark w-100"
                               style="border-radius:20px;">
                               Read More
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>

    @else
        <p class="text-center text-muted">No posts found.</p>
    @endif

</div>
@endsection
