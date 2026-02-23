<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Voting') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="@yield('body_class', '')">
    <nav class="navbar">
        <div class="navbar__inner">
            <a href="{{ route('home') }}" class="navbar__brand">E-Voting</a>
            <ul class="navbar__menu">
                @guest
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('voter.login') }}">Voter Login</a></li>
                    <li><a href="{{ route('voter.register') }}">Register</a></li>
                    <li><a href="{{ route('admin.login') }}">Admin</a></li>
                @endguest
                @auth
                    @if(auth()->user()->isVoter())
                        <li><a href="{{ route('vote.index') }}">Vote</a></li>
                        <li>
                            <form method="POST" action="{{ route('voter.logout') }}" class="navbar__form">
                                @csrf
                                <button type="submit" class="navbar__btn">Log out</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('admin.candidates.index') }}">Candidates</a></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}" class="navbar__form">
                                @csrf
                                <button type="submit" class="navbar__btn">Log out</button>
                            </form>
                        </li>
                    @endif
                @endauth
            </ul>
            <button type="button" class="navbar__toggle" id="nav-toggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    @if(session('success'))
        <div class="alert alert--success alert--global">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert--error alert--global">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert--info alert--global">{{ session('info') }}</div>
    @endif

    <main class="main @yield('main_class', '')">
        @hasSection('split_panel')
            @yield('content')
        @else
            <div class="app-wrap">
                <div class="container @yield('container_class', '') @yield('page_class', '')">
                    @yield('content')
                </div>
            </div>
        @endif
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
