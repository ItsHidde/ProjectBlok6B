<x-base-layout>
    <!-- Filter Section -->
    <div class="mb-8 p-4 bg-slate-800 rounded-lg border border-slate-700">
        <h2 class="text-lg font-semibold text-white mb-4">🔍 Filter Screenings</h2>
        <form method="GET" action="{{ route('screenings.index') }}" class="flex gap-4 flex-wrap">
            <div class="flex-1 min-w-48">
                <label for="genre_id" class="block text-sm text-slate-300 mb-2">Genre</label>
                <select name="genre_id" id="genre_id" class="w-full px-3 py-2 bg-slate-700 text-white rounded border border-slate-600">
                    <option value="">-- Alle genres --</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label for="screening_date" class="block text-sm text-slate-300 mb-2">Datum</label>
                <input type="date" name="screening_date" id="screening_date" value="{{ request('screening_date') }}" class="w-full px-3 py-2 bg-slate-700 text-white rounded border border-slate-600">
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Zoeken</button>
                <a href="{{ route('screenings.index') }}" class="px-4 py-2 bg-slate-600 text-white font-semibold rounded hover:bg-slate-700 transition">Reset</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('screenings.create') }}" class="px-4 py-2 bg-green-600 text-white font-semibold rounded hover:bg-green-700 transition">+ Screening Toevoegen</a>
                    @endif
                @endauth
            </div>
        </form>
    </div>

    <!-- Screenings List -->
    @foreach ($screenings as $screening)
        <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-primary mb-2">{{ $screening->movie->title }}</h2>
            <p class="text-slate-300 mb-2">Film: {{ $screening->movie->title }}</p>
            <p class="text-slate-300">Datum: {{ $screening->screening_date }}</p>
            <p class="text-slate-300">Tijd: {{ $screening->screening_time }}</p>
            <p class="text-sm text-slate-400 mt-2">Zaal: {{ $screening->hall_id }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('screenings.show', $screening) }}" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Details</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('screenings.edit', $screening) }}" class="px-4 py-2 bg-yellow-600 text-white font-semibold rounded hover:bg-yellow-700 transition">Bewerk</a>
                        <form method="POST" action="{{ route('screenings.destroy', $screening) }}" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze screening wilt verwijderen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-700 text-white font-semibold rounded hover:bg-red-800 transition">Verwijderen</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    @endforeach

    @if ($screenings->isEmpty())
        <div class="text-center py-8">
            <p class="text-slate-400">Geen screenings gevonden met deze filters.</p>
        </div>
    @endif
</x-base-layout>