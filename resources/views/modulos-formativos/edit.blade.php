@props(['titulo' => 'null', 'id' => $id, 'modulo' => $modulo])

<x-layout>
    <h2 class="text-4xl font-bold text-center">{{$titulo}}</h2>

    <div class="px-4 py-8">
        <x-formulario-modulo-formativo
            :action="route('modulos-formativos.update', $id)"
            metodo="PUT"
            :modulo="$modulo"
            :ciclo="$ciclo"
            boton="Modificar módulo formativo" />
    </div>
</x-layout>