@props(['titulo' => 'null'])

<x-layout :titulo="$titulo">
    @if ($id != null)
        <h2 class="text-4xl font-bold text-center">
            Perfil del usuario {{ $id }}
        </h2>
        <div class="flex justify-center flex-col">
            <h2 class="text-4xl font-bold text-center">
                {{ $usuario->name }}
            </h2>
            @forelse ($usuario->modulosMatriculados as $modulo)
            <div class="flex justify-center">
                <p>{{$modulo->nombre}}</p>
            </div>
            @empty
                <p>Todavía no se ha matriculado en ningún módulo</p>
            @endforelse
        </div>
    @else
        <h2 class="text-4xl font-bold text-center">
            Mi perfil
        </h2> 
        <div class="flex justify-center flex-col">
            <h2 class="text-4xl font-bold text-center">
                {{ $usuario->name}}
            </h2>
            @forelse ($usuario->modulosMatriculados as $modulo)
            <div class="flex justify-center">
                <p>{{$modulo->nombre}}</p>
            </div>
            @empty
                <p>Todavía no se ha matriculado en ningún módulo</p>
            @endforelse
        </div>
    @endif
</x-layout>
