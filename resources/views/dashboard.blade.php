@php
    use App\Models\Movie;
    use App\Models\Screening;
    use App\Models\Cinema;
    use App\Models\Hall;
    use App\Models\Ticket;
    use App\Models\Genre;
@endphp

<x-base-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">📊 Dashboard</h1>
            <p class="text-slate-400">Overzicht van je bioscoop systeem</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Films -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🎬 Films</p>
                        <p class="text-4xl font-bold text-white">{{ Movie::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🎥</div>
                </div>
                <a href="{{ route('movies.index') }}" class="text-primary text-sm mt-4 inline-block hover:underline">Bekijk →</a>
            </div>

            <!-- Screenings -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🎞️ Screenings</p>
                        <p class="text-4xl font-bold text-white">{{ Screening::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🎭</div>
                </div>
                <a href="{{ route('screenings.index') }}" class="text-primary text-sm mt-4 inline-block hover:underline">Bekijk →</a>
            </div>

            <!-- Bioscopen -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🏢 Bioscopen</p>
                        <p class="text-4xl font-bold text-white">{{ Cinema::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🎪</div>
                </div>
                <p class="text-slate-400 text-xs mt-4">Totale bioscopen</p>
            </div>

            <!-- Zalen -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🪑 Zalen</p>
                        <p class="text-4xl font-bold text-white">{{ Hall::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🛋️</div>
                </div>
                <p class="text-slate-400 text-xs mt-4">Beschikbare zalen</p>
            </div>

            <!-- Tickets -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🎫 Tickets</p>
                        <p class="text-4xl font-bold text-white">{{ Ticket::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🎟️</div>
                </div>
                <p class="text-slate-400 text-xs mt-4">Totale tickets</p>
            </div>

            <!-- Genres -->
            <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 hover:border-primary transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm mb-2">🎨 Genres</p>
                        <p class="text-4xl font-bold text-white">{{ Genre::count() }}</p>
                    </div>
                    <div class="text-5xl opacity-20">🎪</div>
                </div>
                <p class="text-slate-400 text-xs mt-4">Beschikbare genres</p>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="bg-slate-800 rounded-lg p-6 border border-slate-700">
            <h2 class="text-xl font-bold text-white mb-4">🚀 Snelle acties</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('movies.create') }}" class="bg-primary hover:bg-red-600 text-slate-900 font-semibold py-3 px-4 rounded text-center transition">+ Film toevoegen</a>
                <a href="{{ route('screenings.create') }}" class="bg-primary hover:bg-red-600 text-slate-900 font-semibold py-3 px-4 rounded text-center transition">+ Screening toevoegen</a>
                <a href="{{ route('movies.index') }}" class="bg-slate-700 hover:bg-slate-600 text-slate-100 font-semibold py-3 px-4 rounded text-center transition">Films beheren</a>
                <a href="{{ route('screenings.index') }}" class="bg-slate-700 hover:bg-slate-600 text-slate-100 font-semibold py-3 px-4 rounded text-center transition">Screenings beheren</a>
            </div>
        </div>
    </div>
</x-base-layout>
