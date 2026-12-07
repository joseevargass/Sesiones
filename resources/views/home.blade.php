@extends('layouts.app')

@section('content')
    <h1>Página principal</h1>

    @if (session()->has('token'))
        <p>Has iniciado sesión correctamente.</p>
    @else
        <p>Inicia sesión o crea una cuenta para continuar.</p>
    @endif
@endsection
