<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel App</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Modern UI Design -->
    <style>
        body {
            background: url("/storage/bg/main-bg.jpg") no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            animation: fadeInBody 1.2s ease-in-out;
        }

        /* Soft fade animation */
        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Glass effect overlay */
        .glass-container {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(9px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            margin-top: 30px;
            animation: fadeInUp 0.9s ease-out;
        }

        /* smooth slide animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(0, 0, 0, 0.75) !important;
            backdrop-filter: blur(8px);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
            color: #fff !important;
        }

        /* Buttons */
        .btn-modern {
            padding: 10px 25px;
            font-size: 1rem;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 14px rgba(0,0,0,0.2);
        }

        /* Page titles */
        .page-title {
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
            margin-top: 20px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.25);
        }

    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/">My Laravel App</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="glass-container">
            @yield('content')
        </div>
    </div>

</body>
</html>
