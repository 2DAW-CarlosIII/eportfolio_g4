@props(['titulo' => 'null'])

<x-layout :titulo="$titulo">
    @if ($id != null)
        <h2 class="text-4xl font-bold text-center">
            Perfil del usuario {{ $id }}
        </h2>
        <div>
            <h2>{{ $usuario->name }}</h2>
            @foreach ($usuario->modulosMatriculados() as $moduloUsuario)
                <p>{{ $moduloUsuario->nombre }}</p>
            @endforeach
        </div>
    @else
        <h2 class="text-4xl font-bold text-center">
            Mi perfil
        </h2> 
        <div>
            <h2>{{ $usuario->name }}</h2>
            @foreach ($usuario->modulosMatriculados() as $moduloUsuario)
                <p>{{ $moduloUsuario }}</p>
            @endforeach
        </div>  
    @endif
</x-layout>
