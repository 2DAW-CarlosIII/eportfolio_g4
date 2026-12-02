<nav>
    <ul class="flex gap-4 text-sm md:text-base">
        <li>
            <a href="{{ route('home') }}" class="hover:text-orange-500">Inicio</a>
        </li>
        <li>
            <a href="{{route('ciclos-formativos.index')}}" class="hover:text-orange-500">Ciclos formativos</a>
        </li>
        <li>
            <a href="{{ route('familias-profesionales.index') }}" class="hover:text-orange-500">Familias profesionales</a>
        </li>
        <li>
            <a href="{{ route('modulos-formativos.index') }}" class="hover:text-orange-500">
                Módulos formativos
            </a>
        </li>
        <li>
            <a href="{{ route('evidencias.index') }}" class="hover:text-orange-500">Evidencias</a>
        </li>
        <li>
            <a href="{{ route('acerca')}}" class="hover:text-orange-500">Acerca</a>
        </li>
        @guest
            <li>
                <x-bookme.boton :href="route('login')">Entrar</x-bookme.boton>
            </li> 
            <li>
                <x-bookme.boton :href="route('register')">Registrarme</x-bookme.boton>
            </li>           
        @endguest
        @auth
            <span class="text-gray-600">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-gray-900">Salir</button>
            </form>
        @endauth
    </ul>
</nav>
