<x-base-layout>
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-primary mb-8">{{ $screening->movie->title }}</h1>
        
        <div class="bg-slate-800 p-6 rounded-lg mb-8 border border-slate-700">
            <p class="text-slate-300 mb-2"><strong>Datum:</strong> {{ $screening->screening_date }}</p>
            <p class="text-slate-300 mb-2"><strong>Tijd:</strong> {{ $screening->screening_time }}</p>
            <p class="text-slate-300 mb-2"><strong>Zaal:</strong> {{ $screening->hall_id }}</p>
        </div>

        @auth
            <form method="POST" action="{{ route('tickets.store') }}" class="bg-slate-800 p-6 rounded-lg border border-slate-700">
                @csrf
                <input type="hidden" name="screening_id" value="{{ $screening->id }}">
                <input type="hidden" name="status" value="reserved">
                <input type="hidden" name="price" value="10.00">
                
                <label for="seat_number" class="block text-slate-300 font-semibold mb-2">Zitplaats</label>
                <input type="text" name="seat_number" id="seat_number" placeholder="bijv. A1" class="w-full px-4 py-2 bg-slate-700 text-white rounded border border-slate-600 mb-4" required>
                
                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white font-bold rounded hover:bg-green-700 transition">
                    Ticket Boeken
                </button>
            </form>
        @else
            <p class="text-slate-400"><a href="{{ route('login') }}" class="text-primary hover:underline">Inloggen</a> om een ticket te boeken</p>
        @endauth
    </div>
</x-base-layout>