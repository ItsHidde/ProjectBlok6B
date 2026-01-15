<x-base-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-primary">Screening Details</h1>
        <div class="bg-slate-800 p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4 text-primary">Datum: {{ $screening->screening_date }}</h2>
            <p class="text-slate-200 mb-2"><strong>Tijd:</strong> {{ $screening->screening_time }}</p>
            <p class="text-slate-300 mb-2">Film: {{ $screening->movie->title }}</p>
            <p class="text-sm text-slate-400 mt-2">Zaal: {{ $screening->hall_id }}</p>
        </div>
</x-base-layout>