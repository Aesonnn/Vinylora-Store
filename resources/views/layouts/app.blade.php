<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/elements/icon.png') }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#1a2b4b',
                            blue: '#3b82f6',
                            lightGray: '#f1f5f9',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; margin: 0; }
        .page-wrapper { min-height: 100vh; display: flex; flex-direction: column; }
        .page-wrapper > main, .page-wrapper > .main-slot { flex-grow: 1; }
        /* Search dropdown */
        #search-results { position: absolute; top: 100%; left: 0; right: 0; background: #fff; border-radius: 0.5rem; box-shadow: 0 4px 16px rgba(0,0,0,.15); z-index: 100; display: none; overflow: hidden; }
        #search-results .dropdown-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem 0.75rem; cursor: pointer; color: #1f2937; }
        #search-results .dropdown-item:hover { background: #f1f5f9; }
        #search-results .dropdown-item.view-all { justify-content: center; font-weight: 500; color: #3b82f6; padding: 0.6rem; border-top: 1px solid #e2e8f0; }
        #search-results .dropdown-cover { width: 36px; height: 36px; object-fit: cover; border-radius: 4px; }
        #search-results .dropdown-artist { font-weight: 600; font-size: 0.8rem; }
        #search-results .dropdown-title { font-size: 0.75rem; color: #64748b; }
    </style>
    @yield('head')
    <title>@yield('title', 'Vinylora')</title>
</head>
<body class="text-gray-900">
<div class="page-wrapper">

    {{-- ═══════ HEADER ═══════ --}}
    <header class="bg-[#111c27] text-white py-3 px-6 md:px-12 flex items-center justify-between sticky top-0 z-50">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center space-x-2 no-underline text-white">
            <span class="text-xl font-bold tracking-wider flex items-center">
                VINYL<span class="inline-flex items-center justify-center w-5 h-5 bg-white rounded-full mx-0.5">
                    <span class="w-3 h-3 bg-[#111c27] rounded-full flex items-center justify-center">
                        <span class="w-1 h-1 bg-white rounded-full"></span>
                    </span>
                </span>RA STORE
            </span>
        </a>

        {{-- Search bar --}}
        <div class="hidden md:flex flex-1 max-w-md mx-8 relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
            <input id="search" type="text" autocomplete="off"
                   class="block w-full pl-10 pr-3 py-1.5 bg-[#e2e8f0] border-none rounded-full text-gray-800 focus:ring-2 focus:ring-blue-400 focus:outline-none text-sm"
                   placeholder="Search for albums...">
            <div id="search-results"></div>
        </div>

        {{-- Nav --}}
        <nav class="flex items-center space-x-6 text-sm font-medium">
            <a href="{{ route('explore') }}" class="hover:text-blue-300 transition-colors hidden md:inline">Explore</a>

            <div class="flex items-center space-x-4 ml-2">
                @auth
                    {{-- Profile icon --}}
                    <a href="{{ route('profile') }}" class="hover:text-blue-300" aria-label="Profile">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                        </svg>
                    </a>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="post" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-300 transition-colors text-sm font-medium">Logout</button>
                    </form>

                    {{-- Cart icon with badge --}}
                    @php
                        $cart = App\Models\Cart::where('user_id', Auth::id())->first();
                        $cartItemCount = $cart ? App\Models\CartItem::where('cart_id', $cart->cart_id)->count() : 0;
                    @endphp
                    <a href="{{ route('cart') }}" class="relative hover:text-blue-300" aria-label="Cart">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"></path>
                        </svg>
                        @if($cartItemCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartItemCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-blue-300 transition-colors text-sm font-medium">Log In</a>
                    <a href="{{ route('signup') }}" class="hover:text-blue-300 transition-colors text-sm font-medium">Sign Up</a>

                    {{-- Cart icon for guests --}}
                    <a href="{{ route('login') }}" class="hover:text-blue-300" aria-label="Cart">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"></path>
                        </svg>
                    </a>
                @endauth
            </div>

            {{-- Mobile menu toggle --}}
            <button id="mobile-menu-btn" class="md:hidden hover:text-blue-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </nav>
    </header>

    {{-- Mobile nav drawer --}}
    <div id="mobile-drawer" class="hidden bg-[#111c27] text-white px-6 py-4 md:hidden flex-col space-y-3 text-sm font-medium">
        <a href="{{ route('explore') }}" class="block hover:text-blue-300">Explore</a>
    </div>

    {{-- ═══════ CONTENT ═══════ --}}
    <div class="main-slot">
        @yield('content')
    </div>

    {{-- ═══════ FOOTER ═══════ --}}
    <footer class="bg-white py-6 w-full flex flex-col items-center justify-center text-sm text-gray-600 space-y-1 sm:space-y-0 sm:flex-row sm:space-x-4">
        <p>&copy;2026 Vinylora</p>
        <a href="#" class="hover:underline transition-all">Contact us</a>
    </footer>

</div>

<script>
    // ── Search dropdown ──
    let vinylsresult = JSON.parse("{!! addslashes(json_encode($vinylsresult)) !!}");

    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    document.getElementById('search').addEventListener('input', debounce(function() {
        let query = this.value.toLowerCase();
        let results = vinylsresult.filter(v => v.title.toLowerCase().includes(query) || v.artist.toLowerCase().includes(query));
        let dropdown = document.getElementById('search-results');
        dropdown.innerHTML = '';

        if (query.length >= 2 && results.length > 0) {
            let fragment = document.createDocumentFragment();
            results.slice(0, 3).forEach(vinyl => {
                let item = document.createElement('div');
                item.classList.add('dropdown-item');

                let cover = document.createElement('img');
                cover.src = vinyl.cover;
                cover.alt = vinyl.title;
                cover.classList.add('dropdown-cover');

                let info = document.createElement('div');
                let artist = document.createElement('div');
                artist.classList.add('dropdown-artist');
                artist.textContent = vinyl.artist;
                let title = document.createElement('div');
                title.classList.add('dropdown-title');
                title.textContent = vinyl.title;
                info.appendChild(artist);
                info.appendChild(title);

                item.appendChild(cover);
                item.appendChild(info);
                item.addEventListener('click', () => { window.location.href = `/explore/release/${vinyl.vinyl_id}`; });
                fragment.appendChild(item);
            });

            let viewAll = document.createElement('div');
            viewAll.classList.add('dropdown-item', 'view-all');
            viewAll.textContent = 'View all results';
            viewAll.addEventListener('click', () => { window.location.href = `/explore/search?q=${query}`; });
            fragment.appendChild(viewAll);

            dropdown.appendChild(fragment);
            dropdown.style.display = 'block';
        } else {
            dropdown.style.display = 'none';
        }
    }, 300));

    document.getElementById('search').addEventListener('focus', function() {
        if (this.value.length >= 2) document.getElementById('search-results').style.display = 'block';
    });

    document.addEventListener('click', function(e) {
        let dd = document.getElementById('search-results');
        if (!dd.contains(e.target) && e.target.id !== 'search') dd.style.display = 'none';
    });

    // ── Mobile drawer ──
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        let d = document.getElementById('mobile-drawer');
        d.classList.toggle('hidden');
        d.classList.toggle('flex');
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            let d = document.getElementById('mobile-drawer');
            d.classList.add('hidden');
            d.classList.remove('flex');
        }
    });
</script>
</body>
</html>
