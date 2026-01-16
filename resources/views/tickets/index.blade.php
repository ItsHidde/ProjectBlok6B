<x-base-layout>
    <h1 class="text-3xl font-bold text-white mb-8">🎫 Mijn Tickets</h1>

    @forelse ($tickets as $ticket)
        <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-primary mb-2">{{ $ticket->screening->movie->title }}</h2>
            <p class="text-slate-300">Ticket #{{ $ticket->id }}</p>
            <p class="text-slate-300">Datum: {{ $ticket->screening->screening_date }}</p>
            <p class="text-slate-300">Tijd: {{ $ticket->screening->screening_time }}</p>
            <p class="text-slate-300">Zaal: {{ $ticket->screening->hall_id }}</p>
            <p class="text-slate-300">Zitplaats: {{ $ticket->seat_number }}</p>
            <p class="text-sm text-slate-400 mt-2">Status: <span class="font-semibold">{{ ucfirst($ticket->status ?? 'Geboekt') }}</span></p>
            <p class="text-sm text-slate-400">Prijs: €{{ number_format($ticket->price ?? 0, 2) }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('tickets.show', $ticket) }}" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Details</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('tickets.edit', $ticket) }}" class="px-4 py-2 bg-yellow-600 text-white font-semibold rounded hover:bg-yellow-700 transition">Bewerk</a>
                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je dit ticket wilt verwijderen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-700 text-white font-semibold rounded hover:bg-red-800 transition">Verwijderen</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    @empty
        <div class="text-center py-12 bg-slate-800 rounded-lg">
            <p class="text-slate-400 text-lg mb-4">Je hebt nog geen tickets geboekt.</p>
            <a href="{{ route('screenings.index') }}" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Voorstellingen</a>
        </div>
    @endforelse
</x-base-layout>