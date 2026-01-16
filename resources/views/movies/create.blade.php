<x-base-layout>
    <form method="POST" action="{{ route('movies.store') }}" class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-black">Nieuwe Film Toevoegen</h2>

        <div class="mb-4">
            <label for="title" class="block text-black font-semibold mb-2">Titel</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <div class="mb-4">
            <label for="director" class="block text-black font-semibold mb-2">Regisseur</label>
            <input type="text" name="director" id="director" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <div class="mb-4">
            <label for="duration" class="block text-black font-semibold mb-2">Duur in minuten</label>
            <input type="number" name="duration" id="duration" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <div class="mb-4">
            <label for="age_rating" class="block text-black font-semibold mb-2">Leeftijdscategorie</label>
            <input type="text" name="age_rating" id="age_rating" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>
        <div>
            <label for="price" class="block text-black font-semibold mb-2">Prijs (€)</label>
            <input type="number" name="price" id="price" step="0.01" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>
        <div class="mb-4">
            <label for="genre_id" class="block text-black font-semibold mb-2">Genre</label>
            <select name="genre_id" id="genre_id" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
                <option value="">-- Selecteer een genre --</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="w-full bg-primary text-slate-900 font-semibold py-2 px-4 rounded hover:bg-red-600 transition">Film Toevoegen</button>
    </form>
</x-base-layout>