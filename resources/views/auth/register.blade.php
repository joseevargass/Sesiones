@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <h1>Crear cuenta</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="name">Nombre de usuario</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <label for="password">Contraseña (mínimo 8 caracteres)</label>
        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
        @error('password')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Repite la contraseña</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

        <button type="submit" class="button">Crear cuenta</button>
    </form>
@endsection
