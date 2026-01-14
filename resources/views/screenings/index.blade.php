<x-base-layout>
    @foreach ($screenings as $screening)
        <div class="bg-white p-4 rounded shadow mb-4">
            <h3 class="text-xl font-bold">{{ $screening->screening_date }}</h3>
            <p>{{ $screening->screening_time }}</p>
        </div>
    @endforeach
</x-base-layout>