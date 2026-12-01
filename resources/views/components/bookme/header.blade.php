    <header class="border-b-2">
        <div class="mx-auto max-w-5xl px-6 py-4 flex flex-col md:flex-row gap-2 md:gap-8 items-center">
            <a href="/" class="font-bold text-xl">
                <span class="text-orange-500"><i class="bi bi-bookmark-fill"></i> e</span>Portfolio
            </a>
            <x-bookme.navbar/>
            <div class="flex ml-0 md:ml-auto gap-2 md:gap-8 items-center">
                <a href="/" class="text-sm md:text-base hover:text-orange-500">Demo</a>

    @auth
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Salir</button>
        </form>
    @endauth
    
    @guest
    <a href="{{ route('login') }}"
                    class="text-sm md:text-base bg-orange-500 rounded text-white font-bold py-2 px-6 hover:bg-orange-600">Entrar
                    </a>
                <a href="{{ route('register') }}"
                    class="text-sm md:text-base bg-orange-500 rounded text-white font-bold py-2 px-6 hover:bg-orange-600">Registrarse</a>
    @endguest

            
            </div>
        </div>
    </header>