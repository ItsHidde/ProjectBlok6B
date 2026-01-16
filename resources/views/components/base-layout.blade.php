<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Cinema' }}</title>

    <!-- Tailwind CSS v4 Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ef4444',
                        accent: '#1f2937',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-slate-900 text-slate-100 antialiased flex flex-col">

    <!-- Header -->
    <header class="bg-slate-800 shadow sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/"><h1 class="text-2xl font-bold text-primary">🎬 Cinema</h1></a>
            <nav class="text-sm flex gap-6">
                <a href="/" class="hover:text-primary transition">Home</a>
                <a href="/movies" class="hover:text-primary transition">Films</a>
                <a href="/screenings" class="hover:text-primary transition">Voorstellingen</a>
                <a href="/tickets" class="hover:text-primary transition">Tickets</a>
                @auth
                    <a href="/dashboard" class="hover:text-primary transition">{{ Auth::user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="hover:text-primary transition">Uitloggen</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-primary transition">Inloggen</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 py-10">
        <div class="max-w-6xl mx-auto px-6">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 border-t border-slate-700 py-6 text-sm text-center text-slate-400 mt-auto">
        <p>© {{ date('Y') }} Cinema — Geniet van de beste films</p>
    </footer>

</body>
</html>