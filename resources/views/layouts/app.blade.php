<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Chat')</title>

    {{-- Səhifə çəkilməzdən əvvəl işləyir ki, qaranlıq rejimdə ağ ekran görünməsin --}}
    <script>
        (() => {
            let theme = null;
            try { theme = localStorage.getItem('theme'); } catch {}
            theme ??= matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.dataset.bsTheme = theme;
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class')" @auth data-user-id="{{ auth()->id() }}" data-sidebar-url="{{ route('sidebar') }}" @endauth>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">Chat</a>

        @auth
            <a class="text-decoration-none" href="{{ route('rooms.index') }}">
                Otaqlar <span id="unread-total" class="unread d-none" aria-label="oxunmamış mesaj"></span>
            </a>
        @endauth

        <div class="d-flex align-items-center gap-2 ms-auto">
            @auth
                <span class="avatar avatar-sm" style="background: {{ auth()->user()->avatarColor() }}" aria-hidden="true">{{ auth()->user()->initial() }}</span>
                <span class="user-name me-2">{{ auth()->user()->name }}</span>
            @endauth

            <button type="button" id="theme-toggle" class="btn btn-quiet btn-sm"
                    aria-label="Açıq və ya qaranlıq rejimə keç" title="Açıq / qaranlıq rejim">
                <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true">
                    <circle cx="8" cy="8" r="6.5" fill="none" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M8 1.5a6.5 6.5 0 0 1 0 13z" fill="currentColor"/>
                </svg>
            </button>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-quiet btn-sm">Çıxış</button>
                </form>
            @endauth
        </div>
    </header>

    <div class="flash-area">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible shadow-sm" role="status" data-autoclose>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Bağla"></button>
            </div>
        @endif

        {{-- login və register səhifələri xətaları özləri göstərir --}}
        @if ($errors->any() && auth()->check())
            <div class="alert alert-danger alert-dismissible shadow-sm" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Bağla"></button>
            </div>
        @endif
    </div>

    <main class="@yield('main-class', 'container py-4')">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>