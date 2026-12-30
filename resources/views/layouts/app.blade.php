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
                @php($bellCount = auth()->user()->unreadNotifications()->count())
                <div class="dropdown me-2">
                    <button type="button" id="bell" class="btn btn-quiet btn-sm position-relative"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Bildirişlər"
                            data-count="{{ $bellCount }}"
                            data-list-url="{{ route('notifications.index') }}"
                            data-read-url="{{ route('notifications.read') }}"
                            data-rooms-url="{{ route('rooms.index') }}">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
                            <path d="M3 11.5h10c-1-1-1.3-2.2-1.3-4.5a3.7 3.7 0 0 0-7.4 0c0 2.3-.3 3.5-1.3 4.5z"/>
                            <path d="M6.7 14h2.6"/>
                        </svg>
                        <span id="bell-count" class="unread position-absolute top-0 start-100 translate-middle {{ $bellCount ? '' : 'd-none' }}">{{ $bellCount }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0 overflow-hidden shadow"
                         style="--bs-dropdown-bg: var(--panel); width: min(340px, calc(100vw - 2rem))">
                        <div class="px-3 py-2 border-bottom fw-semibold">Bildirişlər</div>
                        <div id="bell-list" class="overflow-y-auto" style="max-height: 60vh">
                            <p class="text-secondary p-3 mb-0">Yüklənir...</p>
                        </div>
                    </div>
                </div>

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