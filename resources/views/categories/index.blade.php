@extends('layouts.app')

@section('content')

<style>
    .categories-bg {
        background: url('/images/landing-bg.jpg') no-repeat center center/cover;
        min-height: 100vh;
        padding: 60px 20px;
        position: relative;
    }

    .categories-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
    }

    .categories-content {
        position: relative;
        z-index: 2;
    }

    .category-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
    }

    .category-title {
        font-weight: 700;
        color: #f7d774;
    }

    .category-btn {
        border-radius: 20px;
        font-weight: 600;
    }
</style>

<div class="categories-bg">
    <div class="categories-overlay"></div>

    <div class="container categories-content">

        <h2 class="text-center mb-4 category-title">
            Travel Categories
        </h2>

        @if($categories->count())
            <div class="row g-4">

                @foreach($categories as $category)
                    <div class="col-md-4">
                        <div class="category-card">

                            <h5 class="mb-2" style="color:#fce083;">{{ $category->name }}</h5>
                            <p class="text-muted">
                                {{ $category->description ?? 'No description.' }}
                            </p>

                            <a href="{{ route('categories.show', $category->id) }}"
                               class="btn btn-warning w-100 category-btn">
                               View Posts
                            </a>

                        </div>
                    </div>
                @endforeach

            </div>

        @else
            <p class="text-center text-light">No categories available.</p>
        @endif

    </div>
</div>

@endsection
