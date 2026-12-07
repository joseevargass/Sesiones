# Sesiones

Ejercicio de Laravel: registro, inicio de sesión, token en la sesión y cierre de sesión.

## Puesta en marcha

Requisitos: PHP 8.3 o superior (con `pdo_sqlite`) y Composer.

```powershell
composer install
```

```powershell
Copy-Item .env.example .env
```

```powershell
php artisan key:generate
```

```powershell
php artisan migrate
```

Si pregunta si debe crear la base de datos SQLite, responde que sí.

```powershell
php artisan serve
```

Abre http://localhost:8000, crea una cuenta e inicia sesión.

## Cómo funciona

- **Login** (`app/Http/Controllers/AuthController.php`): valida los campos, comprueba la contraseña con `Hash::check()`, regenera el identificador de sesión y guarda `token` (`Str::random(60)`) y `name`.
- **Logout:** `session()->invalidate()` y `session()->regenerateToken()`, y vuelve al login.
- **Header** (`resources/views/partials/header.blade.php`): según exista `token` en la sesión, muestra el saludo y el botón de cerrar sesión, o los botones de iniciar sesión y crear cuenta.
- **Rutas protegidas** (`app/Http/Middleware/SessionToken.php`).

El token solo identifica la sesión web; no es un token de API.

## Pruebas

```powershell
php artisan test
```
