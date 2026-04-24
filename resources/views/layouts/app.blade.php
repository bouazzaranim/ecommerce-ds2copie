<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Malachite — Pierres Précieuses de Luxe' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN pour simplicité --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        obsidian:  { DEFAULT: '#0a0a0f', 50: '#1a1a2e', 100: '#16213e' },
                        amethyst:  { DEFAULT: '#7c3aed', light: '#a78bfa', dark: '#5b21b6', glow: '#8b5cf6' },
                        malachite: { DEFAULT: '#10b981', light: '#6ee7b7', dark: '#065f46' },
                        quartz:    { DEFAULT: '#f9a8d4', dark: '#9d174d' },
                        gold:      { DEFAULT: '#d4af37', light: '#fde68a' },
                    },
                    fontFamily: {
                        serif: ['Cormorant Garamond', 'serif'],
                        sans:  ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        /* ── Base ── */
        body { background-color: #0a0a0f; color: #e2e0f0; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0a0a0f; }
        ::-webkit-scrollbar-thumb { background: #7c3aed; border-radius: 3px; }

        /* ── Glow effects ── */
        .glow-purple { box-shadow: 0 0 30px rgba(124,58,237,0.3); }
        .glow-green  { box-shadow: 0 0 20px rgba(16,185,129,0.2); }
        .text-glow   { text-shadow: 0 0 30px rgba(167,139,250,0.5); }

        /* ── Gem card hover ── */
        .gem-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .gem-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(124,58,237,0.35); }

        /* ── Background mesh ── */
        .bg-mesh {
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(124,58,237,0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(16,185,129,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 100%, rgba(124,58,237,0.06) 0%, transparent 50%);
        }

        /* ── Gradient border ── */
        .border-gradient {
            border: 1px solid transparent;
            background: linear-gradient(#16213e, #16213e) padding-box,
                        linear-gradient(135deg, rgba(124,58,237,0.5), rgba(16,185,129,0.3)) border-box;
        }

        /* ── Nav link ── */
        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 0;
            width: 0; height: 1px; background: #a78bfa;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        /* ── Button ── */
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            transition: all 0.3s ease;
        }
        .btn-primary:hover { background: linear-gradient(135deg, #8b5cf6, #7c3aed); transform: translateY(-1px); box-shadow: 0 8px 25px rgba(124,58,237,0.4); }

        .btn-outline {
            border: 1px solid rgba(124,58,237,0.5);
            transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: #7c3aed; background: rgba(124,58,237,0.1); }
    </style>
</head>
<body class="bg-mesh font-sans antialiased min-h-screen flex flex-col">

    {{-- ── NAVBAR ── --}}
    <header class="sticky top-0 z-50 border-b border-white/5 backdrop-blur-xl" style="background:rgba(10,10,15,0.85)">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-lg" style="background:linear-gradient(135deg,#7c3aed,#10b981)">💎</div>
                    <span class="font-serif text-xl font-light tracking-widest text-white group-hover:text-amethyst-light transition-colors">MALACHITE</span>
                </a>

                {{-- Links --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="nav-link text-sm tracking-wider text-white/70 hover:text-white transition-colors {{ request()->routeIs('home') ? 'active text-white' : '' }}">Accueil</a>
                    <a href="{{ route('shop.index') }}" class="nav-link text-sm tracking-wider text-white/70 hover:text-white transition-colors {{ request()->routeIs('shop.*') ? 'active text-white' : '' }}">Boutique</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="nav-link text-sm tracking-wider text-white/70 hover:text-white transition-colors">Commandes</a>
                        <a href="{{ route('wishlist.index') }}" class="nav-link text-sm tracking-wider text-white/70 hover:text-white transition-colors">Souhaits</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link text-sm tracking-wider text-amethyst-light hover:text-white transition-colors">Admin</a>
                        @endif
                    @endauth
                </div>

                {{-- Right actions --}}
                <div class="flex items-center gap-4">
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-white/60 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @php $cartCount = array_sum(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full text-[10px] font-bold flex items-center justify-center text-white" style="background:#7c3aed">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- Auth --}}
                    @guest
                        <a href="{{ route('login') }}" class="btn-outline text-sm text-white/80 px-4 py-1.5 rounded-full">Connexion</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm text-white px-4 py-1.5 rounded-full">Inscription</a>
                    @else
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-sm text-white/70 hover:text-white transition-colors">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden sm:block">{{ auth()->user()->name }}</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all duration-200 rounded-xl border border-white/10 shadow-2xl" style="background:#16213e">
                                <div class="py-1">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors">Mon Profil</a>
                                    <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors">Mes Commandes</a>
                                    <a href="{{ route('wishlist.index') }}" class="block px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors">Liste de Souhaits</a>
                                    <div class="border-t border-white/10 my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-white/5 transition-colors">Déconnexion</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    {{-- ── FLASH MESSAGES ── --}}
    @if(session('success') || session('error'))
        <div class="fixed top-20 right-4 z-50 max-w-sm">
            @if(session('success'))
                <div class="flex items-start gap-3 px-4 py-3 rounded-xl border border-green-500/30 bg-green-900/40 backdrop-blur-sm shadow-xl mb-2">
                    <svg class="w-5 h-5 text-green-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <p class="text-sm text-green-300">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-start gap-3 px-4 py-3 rounded-xl border border-red-500/30 bg-red-900/40 backdrop-blur-sm shadow-xl">
                    <svg class="w-5 h-5 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <p class="text-sm text-red-300">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- ── MAIN CONTENT ── --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ── FOOTER ── --}}
    <footer class="border-t border-white/5 mt-24" style="background:#0d0d18">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background:linear-gradient(135deg,#7c3aed,#10b981)">💎</div>
                        <span class="font-serif text-xl font-light tracking-widest text-white">MALACHITE</span>
                    </div>
                    <p class="text-sm text-white/40 leading-relaxed max-w-sm">Boutique de pierres précieuses et de cristaux de luxe. Chaque pierre est sélectionnée avec soin pour sa qualité et son énergie.</p>
                </div>
                <div>
                    <h4 class="text-xs tracking-widest text-white/60 uppercase mb-4">Boutique</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('shop.index') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Tous les produits</a></li>
                        <li><a href="{{ route('shop.index') }}?category=spiritualite" class="text-sm text-white/40 hover:text-white/80 transition-colors">Spiritualité</a></li>
                        <li><a href="{{ route('shop.index') }}?category=protection" class="text-sm text-white/40 hover:text-white/80 transition-colors">Protection</a></li>
                        <li><a href="{{ route('shop.index') }}?category=rares" class="text-sm text-white/40 hover:text-white/80 transition-colors">Collections Rares</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs tracking-widest text-white/60 uppercase mb-4">Mon Compte</h4>
                    <ul class="space-y-2">
                        @guest
                            <li><a href="{{ route('login') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Connexion</a></li>
                            <li><a href="{{ route('register') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Inscription</a></li>
                        @else
                            <li><a href="{{ route('profile.edit') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Mon Profil</a></li>
                            <li><a href="{{ route('orders.index') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Mes Commandes</a></li>
                            <li><a href="{{ route('wishlist.index') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Liste de Souhaits</a></li>
                        @endguest
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-xs text-white/25">© {{ date('Y') }} Malachite — Tous droits réservés</p>
                <p class="text-xs text-white/25 font-serif italic">Pierres de luxe, énergies d'exception</p>
            </div>
        </div>
    </footer>

</body>
</html>
