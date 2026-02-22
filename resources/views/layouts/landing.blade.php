<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'AnimeStream')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}?v=3">

    <style>
:root {
    --primary-dark: #0b1f2a;
    --sidebar-dark: #0f2c3f;
    --main-bg: #6f8fa3;
    --card-dark: #1c2b36;
    --hover-teal: #18445e;
}

/* Body */
body {
    margin: 0;
    background-color: var(--main-bg);
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar */
.sidebar {
    width: 90px;
    height: 100vh;
    background-color: var(--sidebar-dark);
    position: fixed;
    color: white;
}

.sidebar a {
    display: block;
    padding: 20px;
    text-align: center;
    color: white;
    text-decoration: none;
    transition: 0.2s ease;
}

.sidebar a:hover {
    background-color: var(--hover-teal);
}

/* Main content area */
.main {
    margin-left: 90px;
}

/* Topbar */
.topbar {
    background-color: var(--primary-dark);
    padding: 15px;
    color: white;
}

/* Page content */
.content {
    padding: 20px;
}

/* Anime Cards */
.card-anime {
    background-color: var(--card-dark);
    border: none;
    color: white;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card-anime:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
}

/* Images */
.card-anime img {
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
</style>
</head>
<body>

<div class="sidebar d-flex flex-column align-items-center pt-3">
    <div class="mb-4 text-center">
    <img src="{{ asset('images/logo.png') }}" 
         alt="Logo" 
         style="width: 90px;px;">
</div>

    <a href="{{ route('catalog') }}">📂 Catalog</a>
    <a href="{{ route('schedule') }}">📅 Schedule</a>
    <a href="{{ route('history') }}">⏳ History</a>

@if(auth()->user()->role === 'admin')
    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('animes.index') }}">⚙ Admin Panel</a>
@endif
</div>

<div class="main">


    <div class="topbar d-flex justify-content-between align-items-center">

    <form method="GET" action="{{ route('catalog') }}" class="w-25">
      <input 
        type="text" 
        name="search"
        value="{{ request('search') }}"
        class="form-control"
        placeholder="Search anime...">
    </form>

    <div>
        @auth
            <div class="d-flex align-items-center gap-2">
                <span class="text-white">
                    👤 {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">
                        Logout
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                Login
            </a>
        @endauth
    </div>

</div>


    <div class="content">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
