<x-app-layout>
    <h1 class="text-3xl font-bold mb-6">Projects</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($projects as $project)
            <div class="bg-white p-4 shadow rounded">
                <h2 class="text-xl font-semibold">{{ $project['name'] }}</h2>
                <p>{{ $project['description'] }}</p>
            </div>
        @endforeach
    </div>
</x-app-layout>