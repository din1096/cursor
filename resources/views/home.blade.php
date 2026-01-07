<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-4xl font-bold mb-6">Welkom bij mijn portfolio</h1>

        <p class="text-lg text-gray-700 mb-4">
            Naam: {{ $portfolio['name'] ?? 'Dinho Hooi' }}
        </p>

        <p class="text-lg text-gray-700 mb-4">
            Leeftijd: {{ $portfolio['age'] ?? '19' }}
        </p>

        <p class="text-lg text-gray-700 mb-4">
            E-mail: {{ $portfolio['email'] ?? 'dinhohooi@gmail.com' }}
        </p>

        <p class="text-lg text-gray-700 mb-4">
            Telefoon: {{ $portfolio['phone'] ?? '06-12345678' }}
        </p>

        <p class="text-lg text-gray-700 mb-4">
            Opleiding: {{ $portfolio['education'] ?? 'Software Development' }}
        </p>

        <p class="text-lg text-gray-700 mb-4">
            Werkervaring: {{ $portfolio['experience'] ?? 'mdonalds' }}
        </p>

        @if(!empty($portfolio['qualities']))
        <p class="text-lg text-gray-700 mb-4">
            Kwaliteiten: {{ $portfolio['qualities'] }}
        </p>
        @endif

        @if(!empty($portfolio['about']))
        <p class="text-lg text-gray-700 mb-4">
            Over mij: {{ $portfolio['about'] }}
        </p>
        @endif
    </div>
</x-app-layout>
