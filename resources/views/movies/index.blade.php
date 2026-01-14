<x-base-layout>
@foreach ($movies as $movie)
    <div class="mb-6 p-4 bg-slate-800 rounded-lg shadow">
        <h2 class="text-xl font-semibold text-primary mb-2">{{ $movie->title }}</h2>
        <p class="text-slate-300">{{ $movie->description }}</p>
        <p class="text-sm text-slate-400 mt-2">Duur: {{ $movie->duration }} minuten</p>
       <a href="{{ route('movies.show', $movie) }}" class="mt-4 inline-block px-4 py-2 bg-primary text-slate-900 font-semibold rounded hover:bg-red-600 transition">Bekijk Details</a>
    </div>

@endforeach
</x-base-layout>