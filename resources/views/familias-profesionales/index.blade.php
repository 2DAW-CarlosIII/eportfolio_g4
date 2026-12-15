<x-layout titulo="Familias profesionales">
    <div>
        <h1 class="text-2xl font-semibold mb-4">Familias profesionales</h1>
        @auth
            
        
        <a href="{{ route('familias-profesionales.create') }}"
        class="inline-block mb-6 px-4 py-2 border border-orange-500 rounded text-orange-500 font-medium hover:bg-orange-500 hover:text-white">
        Añadir familia profesional
        </a>
        @endauth

        <form method="GET" action="{{route('familias-profesionales.index') }}" class="flex gap-2 mb-4">
            <input type="text" name="buscar" value="{{$buscar}}" placeholder="Buscar por nombre"
                class="flex-1 px-3 py-2 border-gray-300 rounded">
                <button type="submit" class="px-4 py-2 rounded bg-orange-500 text-white">Buscar</button>
        </form>
        <p class="mb-4 text-sm text-gray-600">{{ $familias->count() }} familias profesionales</p>
        <div class="grid gap-x-8 sm:grid-cols-2">
            @foreach ($familias as $familia)
                @php($id = $familia->id)
                <x-familia-profesional :id="$id" :familia="$familia"/>
            @endforeach
        </div>
    </div>
</x-layout>