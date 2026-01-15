<x-base-layout>
    <form method="POST" action="{{ route('screenings.store') }}" class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-black">Nieuwe Screening Toevoegen</h2>

        <div class="mb-4">
            <label for="movie_id" class="block text-black font-semibold mb-2">Film</label>
            <select name="movie_id" id="movie_id" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
                <option value="">-- Selecteer een film --</option>
                @foreach ($movies as $movie)
                    <option value="{{ $movie->id }}">{{ $movie->title }} - {{ $movie->director }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="cinema_id" class="block text-black font-semibold mb-2">Bioscoop</label>
            <select name="cinema_id" id="cinema_id" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
                <option value="">-- Selecteer een bioscoop --</option>
                @foreach ($cinemas as $cinema)
                    <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="hall_id" class="block text-black font-semibold mb-2">Zaal</label>
            <select name="hall_id" id="hall_id" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
                <option value="">-- Selecteer een zaal --</option>
                @foreach ($halls as $hall)
                    <option value="{{ $hall->id }}">{{ $hall->name }} (Capaciteit: {{ $hall->capacity }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="screening_date" class="block text-black font-semibold mb-2">Datum</label>
            <input type="date" name="screening_date" id="screening_date" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <div class="mb-4">
            <label for="screening_time" class="block text-black font-semibold mb-2">Tijd</label>
            <input type="time" name="screening_time" id="screening_time" class="w-full border border-gray-300 rounded-md p-2 text-black font-medium" required>
        </div>

        <button type="submit" class="w-full bg-primary text-slate-900 font-semibold py-2 px-4 rounded hover:bg-red-600 transition">Screening Toevoegen</button>
    </form>
</x-base-layout>