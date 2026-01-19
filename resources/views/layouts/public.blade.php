<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Smart RestoPOS' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f2ea;
            --ink: #1f2a1f;
            --accent: #f97316;
            --accent-dark: #c2410c;
            --card: #ffffff;
        }
        body {
            font-family: "Space Grotesk", sans-serif;
            background: radial-gradient(circle at top left, #fde68a 0%, #fef9c3 35%, var(--bg) 100%);
            color: var(--ink);
        }
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
        }
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .btn-accent:hover {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('menu') }}">Smart RestoPOS</a>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-outline-dark" href="{{ route('checkout') }}">Cart</a>
            <a class="btn btn-accent" href="{{ route('menu') }}">Menu</a>
        </div>
    </div>
</nav>

<main class="py-4">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
