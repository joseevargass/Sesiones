@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <h1>Iniciar sesión</h1>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <label for="password">Contraseña</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        @error('password')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <button type="submit" class="button">Entrar</button>
    </form>
@endsection
