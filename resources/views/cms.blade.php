<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-3xl font-bold mb-6">CMS Dashboard</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Portfolio formulier -->
        <h2 class="text-2xl font-semibold mb-4">Portfolio gegevens</h2>
        <form action="{{ route('cms.portfolio.save') }}" method="POST" class="mb-8">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Naam:</label>
                <input type="text" name="name" value="{{ $portfolio['name'] ?? '' }}" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Leeftijd:</label>
                <input type="number" name="age" value="{{ $portfolio['age'] ?? '' }}" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail:</label>
                <input type="email" name="email" value="{{ $portfolio['email'] ?? '' }}" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Telefoon:</label>
                <input type="text" name="phone" value="{{ $portfolio['phone'] ?? '' }}" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Opleiding:</label>
                <textarea name="education" rows="3" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $portfolio['education'] ?? '' }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Werkervaring:</label>
                <textarea name="experience" rows="3" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $portfolio['experience'] ?? '' }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kwaliteiten:</label>
                <textarea name="qualities" rows="2" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $portfolio['qualities'] ?? '' }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Over mij:</label>
                <textarea name="about" rows="4" class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $portfolio['about'] ?? '' }}</textarea>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg mt-2 hover:bg-indigo-700 transition-colors font-semibold">Opslaan portfolio</button>
        </form>

        <!-- Project toevoegen formulier -->
        <h2 class="text-2xl font-semibold mb-4">Nieuw project toevoegen</h2>
        <form action="{{ route('cms.project.save') }}" method="POST" class="mb-8">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Project naam:</label>
                <input type="text" name="name" required class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Korte beschrijving:</label>
                <textarea name="description" rows="3" required class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg mt-2 hover:bg-green-700 transition-colors font-semibold">Project toevoegen</button>
        </form>

        <!-- Lijst bestaande projecten -->
        @if(!empty($projects))
            <h2 class="text-2xl font-semibold mb-4">Bestaande projecten</h2>
            <div class="space-y-3">
                @foreach($projects as $index => $project)
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex justify-between items-start">
                        <div>
                            <strong class="text-lg text-gray-900">{{ $project['name'] }}</strong>
                            <p class="text-gray-600 mt-1">{{ $project['description'] }}</p>
                        </div>
                        <form action="{{ route('cms.project.delete') }}" method="POST" class="ml-4">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="index" value="{{ $index }}">
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm font-semibold" onclick="return confirm('Weet je zeker dat je dit project wilt verwijderen?')">
                                Verwijderen
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <p class="text-gray-600">Nog geen projecten toegevoegd.</p>
            </div>
        @endif
    </div>
</x-app-layout>
