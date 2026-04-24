<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Malachite</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Inter:wght@300;400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0a0a0f; }
        .bg-mesh { background-image: radial-gradient(ellipse at 30% 50%, rgba(124,58,237,0.15) 0%, transparent 60%), radial-gradient(ellipse at 70% 20%, rgba(16,185,129,0.08) 0%, transparent 50%); }
        .border-gradient { border: 1px solid transparent; background: linear-gradient(#16213e, #16213e) padding-box, linear-gradient(135deg, rgba(124,58,237,0.4), rgba(16,185,129,0.2)) border-box; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #5b21b6); transition: all 0.3s ease; }
        .btn-primary:hover { background: linear-gradient(135deg, #8b5cf6, #7c3aed); transform: translateY(-1px); }
        .input-dark { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; }
        .input-dark:focus { outline: none; border-color: rgba(124,58,237,0.5); }
        .input-dark::placeholder { color: rgba(255,255,255,0.2); }
    </style>
</head>
<body class="bg-mesh min-h-screen flex items-center justify-center font-sans" style="font-family:'Inter',sans-serif">

    <div class="w-full max-w-md px-6">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl" style="background:linear-gradient(135deg,#7c3aed,#10b981)">💎</div>
                <span style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:300;letter-spacing:.2em;color:white">MALACHITE</span>
            </a>
            <p class="text-sm text-white/30 mt-3" style="font-family:'Cormorant Garamond',serif;font-style:italic">Bienvenue dans votre espace</p>
        </div>

        {{-- Card --}}
        <div class="border-gradient rounded-2xl p-8" style="background:rgba(22,33,62,0.8);backdrop-filter:blur(20px)">
            <h1 class="text-white text-xl font-light mb-6" style="font-family:'Cormorant Garamond',serif">Connexion</h1>

            @if (session('status'))
                <div class="mb-4 text-sm text-green-400 p-3 rounded-xl border border-green-500/20 bg-green-900/20">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input-dark w-full rounded-xl px-4 py-3 text-sm">
                    @error('email')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Mot de passe</label>
                    <input type="password" name="password" required
                           class="input-dark w-full rounded-xl px-4 py-3 text-sm">
                    @error('password')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-purple-600">
                        <span class="text-xs text-white/40">Se souvenir de moi</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-purple-400/70 hover:text-purple-400 transition-colors">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white text-sm tracking-wider font-medium mt-2">
                    Se connecter
                </button>
            </form>

            <p class="text-center text-sm text-white/30 mt-6">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-purple-400/80 hover:text-purple-400 transition-colors ml-1">S'inscrire</a>
            </p>
        </div>
    </div>
</body>
</html>
