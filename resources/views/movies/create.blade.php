<x-base-layout>
    <form method="POST" action="{{ route('movies.store') }}" class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-black">Nieuwe Film Toevoegen</h2>

        <div class="mb-4">
            <label for="title" class="block text-black font-semibold mb-2">Titel</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>
        <div>
            <label for="director" class="block text-black font-semibold mb-2">Regisseur</label>
            <input type="text" name="director" id="director" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>
        <div class="mb-4">
            <label for="duration" class="block text-black font-semibold mb-2">Duur in minuten</label>
            <textarea name="duration" id="duration" rows="4" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required></textarea>
        </div>

        <div class="mb-4">
            <label for="age_rating" class="block text-black font-semibold mb-2">Leeftijdscategorie</label>
            <input type="text" name="age_rating" id="age_rating" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <div class="mb-4">
            <label for="screening" class="block text-black font-semibold mb-2">Screening</label>
            <select name="screening_id" id="screening" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
                <option value="">-- Select a Screening --</option>
                @foreach ($screenings as $screening)
                    <option value="{{ $screening->id }}">{{ $screening->screening_date }} - {{ $screening->screening_time }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white font-semibold px-4 py-2 rounded-md hover:bg-blue-700">Opslaan</button>
        </div>
</x-base-layout>