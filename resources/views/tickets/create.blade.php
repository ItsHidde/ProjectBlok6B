<x-base-layout>
    <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
        <h2 class="text-xl font-semibold text-primary mb-2">Nieuw Ticket Aanmaken</h2>
        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="screening_id" class="block text-sm text-slate-300 mb-2">Selecteer Screening</label>
                <select name="screening_id" id="screening_id" class="w-full px-3 py-2 bg-slate-700 text-white rounded border border-slate-600">
                    @foreach ($screenings as $screening)
                        <option value="{{ $screening->id }}">
                            {{ $screening->movie->title }} - {{ $screening->screening_date }} {{ $screening->screening_time }}
                        </option>
                    @endforeach
                </select>
    </div>
    <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-slate-600 text-white font-semibold rounded hover:bg-slate-700 transition">Terug naar Tickets</a>
</x-base-layout>