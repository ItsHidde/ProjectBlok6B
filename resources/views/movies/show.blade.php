<x-base-layout>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6">{{ $movie->title }}</h1>
        <p class="mb-4"><strong>Director:</strong> {{ $movie->director }}</p>
        <p class="mb-4"><strong>Duration:</strong> {{ $movie->duration }} minutes</p>
        <p class="mb-4"><strong>Age Rating:</strong> {{ $movie->age_rating }}</p>
        
        <p>{{ $movie->description }}</p>
    </div>
</x-base-layout>