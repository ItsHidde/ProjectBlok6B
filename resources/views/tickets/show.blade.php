<x-base-layout>
     <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-4xl font-bold mb-6 text-primary">Ticket #{{ $ticket->id }}</h1>
        
        <div class="mb-4 p-4 bg-slate-800 rounded-lg shadow">
            <p class="text-slate-300 mb-2">seat number: {{ $ticket->seat_number }}</p>
            <p class="text-slate-300 mb-2">Datum: {{ $ticket->screening->screening_date }}</p>
            <p class="text-slate-300 mb-2">Tijd: {{ $ticket->screening->screening_time }}</p>
            <p class="text-sm text-slate-400 mt-2">Status: {{ $ticket->status }}</p>
        </div>
        <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Terug naar Tickets</a>
</x-base-layout>