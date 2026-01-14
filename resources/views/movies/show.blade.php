<x-base-layout>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6">{{ $movie->title }}</h1>
        <p class="mb-4"><strong>Genre:</strong> {{ $movie->genre }}</p>
        <p class="mb-4"><strong>Duration:</strong> {{ $movie->duration }} minutes</p>
        <p class="mb-4"><strong>Description:</strong></p>
        <p>{{ $movie->description }}</p>
    </div>
</x-base-layout>