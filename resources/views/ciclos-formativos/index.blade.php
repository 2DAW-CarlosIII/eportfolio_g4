
<x-layout titulo="Ciclos formativos">
    @auth
        <div class="mb-6 flex justify-end">
            <x-bookme.boton :href="route('ciclos-formativos.create')">
                Añadir ciclo formativo
            </x-bookme.boton>
        </div>
    @endauth

    <div class="mb-6 space-y-3">
        <p class="font-semibold">
            Se muestran {{ $cantidad }} ciclos formativos.
        </p>

        <div class="flex flex-wrap gap-4">
            <a href="{{ route('ciclos-formativos.index') }}"
               class="underline">
                Todos
            </a>

            <a href="{{ route('ciclos-formativos.index', ['grado' => 'basico']) }}"
               class="underline">
                Básico
            </a>

            <a href="{{ route('ciclos-formativos.index', ['grado' => 'medio']) }}"
               class="underline">
                Medio
            </a>

            <a href="{{ route('ciclos-formativos.index', ['grado' => 'superior']) }}"
               class="underline">
                Superior
            </a>
        </div>
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
        @forelse ($ciclosFormativos as $cicloFormativo)
            <x-tarjeta-ciclo-formativo-listado
                :cicloFormativo="$cicloFormativo"
                :id="$cicloFormativo->id"
            />
        @empty
            <li>Todavía no hay ciclos formativos.</li>
        @endforelse
    </ul>
</x-layout>
