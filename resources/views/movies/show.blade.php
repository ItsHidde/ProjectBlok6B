<x-base-layout>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-4xl font-bold mb-6 text-primary">{{ $movie->title }}</h1>
        
        <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 mb-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-slate-400 text-sm mb-2">Regisseur</p>
                    <p class="text-white text-lg font-semibold">{{ $movie->director }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-sm mb-2">Duur</p>
                    <p class="text-white text-lg font-semibold">{{ $movie->duration }} minuten</p>
                </div>
                <div>
                    <p class="text-slate-400 text-sm mb-2">Leeftijdsclassificatie</p>
                    <p class="text-white text-lg font-semibold">{{ $movie->age_rating }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-sm mb-2">Genre</p>
                    <p class="text-primary text-lg font-semibold">{{ $movie->genre->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-sm mb-2">Prijs</p>
                    <p class="text-white text-lg font-semibold">€{{ number_format($movie->price, 2) }}</p>
                </div>
            </div>
        </div>
        <a href="{{ route('tickets.create') }}?movie_id={{ $movie->id }}" class="inline-block mb-6 px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">🎟️ Ticket Kopen</a>
        <a href="{{ route('movies.index') }}" class="inline-block px-4 py-2 bg-slate-700 text-slate-100 font-semibold rounded hover:bg-slate-600 transition">← Terug naar films</a>
    </div>
</x-base-layout>