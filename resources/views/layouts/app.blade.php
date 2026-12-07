<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · Sesiones</title>
    <style>
        body { margin: 0; font-family: system-ui, sans-serif; background: #f4f5f7; color: #1f2933; }
        header { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: space-between; align-items: center; padding: 1rem 2rem; background: #fff; border-bottom: 1px solid #e4e7eb; }
        header nav { display: flex; gap: .75rem; align-items: center; }
        header form { margin: 0; }
        .brand { font-weight: 700; color: inherit; text-decoration: none; }
        .button { display: inline-block; padding: .5rem 1rem; border: 1px solid #2563eb; border-radius: .375rem; background: #2563eb; color: #fff; font: inherit; text-decoration: none; cursor: pointer; }
        .button.secondary { background: #fff; color: #2563eb; }
        main { max-width: 22rem; margin: 3rem auto; padding: 0 1rem; }
        label { display: block; margin: 1rem 0 .25rem; }
        input { box-sizing: border-box; width: 100%; padding: .5rem; border: 1px solid #9aa5b1; border-radius: .375rem; font: inherit; }
        main .button { margin-top: 1.5rem; width: 100%; }
        .error { color: #b91c1c; margin: .25rem 0 0; }
        .status { color: #15803d; }
    </style>
</head>
<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>
</body>
</html>
