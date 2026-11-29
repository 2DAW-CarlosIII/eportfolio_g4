@props(['titulo' => $titulo, 'id', 'cicloFormativo'])

<x-layout>
    <h2 class="text-4xl font-bold text-center">
        {{ $titulo }}
    </h2>

    <div class="flex justify-center">
        <x-formulario-ciclo-formativo
            action="update"
            :id="$id"
            :ciclo-formativo="$cicloFormativo"
        />
    </div>
</x-layout>