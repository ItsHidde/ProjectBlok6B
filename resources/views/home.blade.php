<x-base-layout>
    <div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800">
        <!-- Hero Section -->
        <div class="max-w-6xl mx-auto px-4 py-20">
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-bold text-primary mb-4">🎬 CinemaHub</h1>
                <p class="text-xl text-slate-300">Beheer je filmbioscopen met gemak</p>
            </div>

            <!-- Main Grid -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <!-- Films Card -->
                <div class="bg-slate-800 rounded-lg shadow-lg hover:shadow-xl transition p-8">
                    <div class="text-4xl mb-4">🎥</div>
                    <h2 class="text-2xl font-bold text-primary mb-3">Films</h2>
                    <p class="text-slate-300 mb-6">Beheer alle films in je collectie. Voeg nieuwe films toe, bewerk ze of verwijder ze.</p>
                    <div class="flex gap-3">
                        <a href="{{ route('movies.index') }}" class="flex-1 bg-primary text-slate-900 font-semibold py-2 px-4 rounded hover:bg-red-600 transition text-center">Bekijk Films</a>
                        @auth
                            <a href="{{ route('movies.create') }}" class="flex-1 bg-slate-700 text-primary font-semibold py-2 px-4 rounded hover:bg-slate-600 transition text-center">+ Nieuw</a>
                        @endauth
                    </div>
                </div>

                <!-- Screenings Card -->
                <div class="bg-slate-800 rounded-lg shadow-lg hover:shadow-xl transition p-8">
                    <div class="text-4xl mb-4">🎞️</div>
                    <h2 class="text-2xl font-bold text-primary mb-3">Screenings</h2>
                    <p class="text-slate-300 mb-6">Plan filmvertoningen in jouw bioscopen. Kies film, zaal en horaire.</p>
                    <div class="flex gap-3">
                        <a href="{{ route('screenings.index') }}" class="flex-1 bg-primary text-slate-900 font-semibold py-2 px-4 rounded hover:bg-red-600 transition text-center">Bekijk Screenings</a>
                        @auth
                            <a href="{{ route('screenings.create') }}" class="flex-1 bg-slate-700 text-primary font-semibold py-2 px-4 rounded hover:bg-slate-600 transition text-center">+ Nieuw</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Auth Section -->
            <div class="text-center">
                @auth
                    <div class="bg-slate-800 rounded-lg p-8">
                        <p class="text-slate-300 mb-4">Welkom, <span class="text-primary font-bold">{{ Auth::user()->name }}</span>!</p>
                        <a href="{{ route('dashboard') }}" class="inline-block bg-primary text-slate-900 font-semibold py-2 px-6 rounded hover:bg-red-600 transition">
                            Naar Dashboard
                        </a>
                    </div>
                @else
                    <div class="bg-slate-800 rounded-lg p-8">
                        <p class="text-slate-300 mb-4">Inloggen om films en screenings te beheren</p>
                        <div class="flex gap-4 justify-center">
                            <a href="{{ route('login') }}" class="bg-primary text-slate-900 font-semibold py-2 px-6 rounded hover:bg-red-600 transition">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="bg-slate-700 text-primary font-semibold py-2 px-6 rounded hover:bg-slate-600 transition">
                                Registreer
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-base-layout>
