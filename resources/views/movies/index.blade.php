<x-base-layout>
    <!-- Filter Section -->
    <div class="mb-8 p-4 bg-slate-800 rounded-lg border border-slate-700">
        <h2 class="text-lg font-semibold text-white mb-4">🔍 Filter Films</h2>
        <form method="GET" action="{{ route('movies.index') }}" class="flex gap-4 flex-wrap">
            <div class="flex-1 min-w-48">
                <label for="price" class="block text-sm text-slate-300 mb-2">Maximale Prijs</label>
                <input type="number" name="price" id="price" step="0.01" value="{{ request('price') }}" placeholder="Max. prijs" class="w-full px-3 py-2 bg-slate-700 text-white rounded border border-slate-600">
            </div>
            <div class="flex-1 min-w-48">
                <label for="age_rating" class="block text-sm text-slate-300 mb-2">Leeftijdsgrens</label>
                <select name="age_rating" id="age_rating" class="w-full px-3 py-2 bg-slate-700 text-white rounded border border-slate-600">
                    <option value="">-- Alle leeftijden --</option>
                    <option value="0" {{ request('age_rating') == '0' ? 'selected' : '' }}>0+</option>
                    <option value="6" {{ request('age_rating') == '6' ? 'selected' : '' }}>6+</option>
                    <option value="12" {{ request('age_rating') == '12' ? 'selected' : '' }}>12+</option>
                    <option value="16" {{ request('age_rating') == '16' ? 'selected' : '' }}>16+</option>
                    <option value="18" {{ request('age_rating') == '18' ? 'selected' : '' }}>18+</option>
                </select>
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Zoeken</button>
                <a href="{{ route('movies.index') }}" class="px-4 py-2 bg-slate-600 text-white font-semibold rounded hover:bg-slate-700 transition">Reset</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('movies.create') }}" class="px-4 py-2 bg-green-600 text-white font-semibold rounded hover:bg-green-700 transition">+ Film Toevoegen</a>
                    @endif
                @endauth
            </div>
        </form>
    </div>

    <!-- Movies List -->
    @foreach ($movies as $movie)
        <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-primary mb-2">{{ $movie->title }}</h2>
            <p class="text-slate-300">{{ $movie->description }}</p>
            <p class="text-sm text-slate-400 mt-2">Duur: {{ $movie->duration }} minuten</p>
            <p class="text-sm text-slate-400">Leeftijdsgrens: {{ $movie->age_rating }}</p>
            <p class="text-sm text-slate-400">Prijs: €{{ number_format($movie->price, 2) }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('movies.show', $movie) }}" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Details</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('movies.edit', $movie) }}" class="px-4 py-2 bg-yellow-600 text-white font-semibold rounded hover:bg-yellow-700 transition">Bewerk</a>
                        <form method="POST" action="{{ route('movies.destroy', $movie) }}" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze film wilt verwijderen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-700 text-white font-semibold rounded hover:bg-red-800 transition">Verwijderen</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    @endforeach

    @if ($movies->isEmpty())
        <div class="text-center py-8">
            <p class="text-slate-400">Geen films gevonden met deze filters.</p>
        </div>
    @endif
</x-base-layout>