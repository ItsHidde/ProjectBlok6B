<x-base-layout>
@foreach ($screenings as $screening)
    <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
        <h2 class="text-xl font-semibold text-primary mb-2">{{ $screening->movie->title }}</h2>
        <p class="text-slate-300 mb-2">Film: {{ $screening->movie->title }}</p>
        <p class="text-slate-300">Datum: {{ $screening->screening_date }}</p>
        <p class="text-slate-300">Tijd: {{ $screening->screening_time }}</p>
        <p class="text-sm text-slate-400 mt-2">Zaal: {{ $screening->hall_id }}</p>
        <a href="{{ route('screenings.show', $screening) }}" class="mt-4 inline-block px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Details</a>
    </div>

@endforeach
</x-base-layout>