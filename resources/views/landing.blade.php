<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Destination Explorer</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        .hero-section {
            background: url('/images/landing-bg.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 750px;
        }

        h1 {
            font-size: 3.2rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
            text-shadow: 0 3px 15px rgba(0, 0, 0, 0.7);
        }

        /* GOLD GRADIENT TEXT */
        .hero-desc {
            font-size: 1.35rem;
            background: linear-gradient(90deg, #f7d774, #f4b942);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 500;
            margin-bottom: 25px;
        }

        .btn-custom {
            padding: 12px 35px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <div class="hero-section">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1>Explore Beautiful Destinations</h1>

            <p class="hero-desc">
                Discover amazing locations, adventure spots, and travel experiences around the world.
            </p>

            <a href="{{ route('posts.index') }}" class="btn btn-primary btn-custom">Explore Posts</a>
            <a href="{{ route('categories.index') }}" class="btn btn-light btn-custom">View Categories</a>
        </div>
    </div>

</body>
</html>
