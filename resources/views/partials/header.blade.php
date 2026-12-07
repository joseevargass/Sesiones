<header>
    <a class="brand" href="{{ route('home') }}">Sesiones</a>

    <nav>
        @if (session()->has('token'))
            <span>Hola, {{ session('name') }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button secondary">Cerrar sesión</button>
            </form>
        @else
            <a class="button secondary" href="{{ route('login') }}">Iniciar sesión</a>
            <a class="button" href="{{ route('register') }}">Crear cuenta</a>
        @endif
    </nav>
</header>
