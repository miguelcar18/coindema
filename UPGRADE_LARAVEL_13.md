# Actualización a Laravel 13

## Contexto
- **Fecha:** 2026-12-09
- **Proyecto:** `coindema` (`/home/miguelcar18/projects/personales/coindema`)
- **Versión origen detectada:** Laravel 5.1.x (según `composer.json`)
- **Versión objetivo:** Laravel 13 (`laravel/framework ^13.0`)
- **PHP detectado en entorno:** PHP 8.4.28 (CLI)

> Nota: esta actualización adapta la estructura y el código base del proyecto al estilo de Laravel 11/12/13. No se ejecutó `composer update/install` ni pruebas automatizadas en este entorno como parte de este cambio; se recomienda validación funcional completa después de instalar dependencias.

## Resumen de cambios
### 1) Dependencias (`composer.json`)
- Actualizado requisito de PHP de `>=5.5.9` a `^8.2`.
- Actualizado framework de `laravel/framework 5.1.*` a `laravel/framework ^13.0`.
- Reemplazado `illuminate/html ~5.0` por `laravelcollective/html ^6.5` (paquete sucesor para `Form`/`HTML`).
- Actualizado `barryvdh/laravel-dompdf` de `0.6.*` a `^3.0`.
- Agregado `laravel/tinker ^2.10`.
- Dependencias de desarrollo modernizadas:
  - `fzaninotto/faker` -> `fakerphp/faker ^1.23`
  - `phpunit/phpunit ~4.0` -> `phpunit/phpunit ^11.5`
  - `mockery/mockery 0.9.*` -> `mockery/mockery ^1.6`
  - `phpspec/phpspec` eliminado (no estándar en skeleton actual).
  - Agregados `laravel/pail`, `laravel/pint`, `laravel/sail`, `nunomaduro/collision`.
- `autoload` actualizado a PSR-4 moderno (`Database\Factories\`, `Database\Seeders\`, `Tests\`).
- Scripts de Composer actualizados al estilo Laravel moderno (`package:discover`, publicación de assets, etc.).
- Añadidas secciones `extra.laravel`, `config.allow-plugins`, `minimum-stability` y `prefer-stable`.

### 2) Bootstrap / entrada de la aplicación (estilo Laravel 11+ / 13)
- **`bootstrap/app.php`** reescrito al nuevo formato usando `Application::configure()`:
  - Carga rutas desde `routes/web.php` y `routes/console.php`.
  - Endpoint de health: `/up`.
  - Alias de middleware registrados (`auth`, `guest`).
  - Configuración de excepciones centralizada.
- **`artisan`** actualizado al bootstrap nuevo (`Application::handleCommand(...)`).
- **`index.php`** (entrypoint web en raíz del proyecto) actualizado al bootstrap nuevo (`Application::handleRequest(...)`).
- Se creó **`bootstrap/cache/.gitignore`** implícito por estructura (directorio creado; pendiente de contenido si se desea igualar skeleton).

### 3) Rutas
- Creado **`routes/web.php`** con las rutas de la aplicación migradas desde `app/Http/routes.php`.
- Rutas convertidas al formato de arrays controladores `[Clase::class, 'metodo']` (compatible con Laravel 13).
- Se conservó la ruta legacy como **`app/Http/routes.php.legacy`** (respaldo).
- Creado **`routes/console.php`** con comando `inspire` de ejemplo.

### 4) Configuración
- **`config/app.php`** modernizado:
  - Uso de `ServiceProvider::defaultProviders()` y `Facade::defaultAliases()`.
  - Configuración por variables de entorno (`APP_NAME`, `APP_ENV`, `APP_URL`, `APP_LOCALE`, etc.).
  - Registro de paquetes: `Collective\Html\HtmlServiceProvider` y `Barryvdh\DomPDF\ServiceProvider`.
  - Aliases actualizados: `Form`/`HTML` a `Collective\Html\*`, `PDF` a `Barryvdh\DomPDF\Facade\Pdf`.
- **`config/auth.php`** migrado al formato moderno (guards/providers/passwords por defecto).
- **`.env.example`** actualizado a variables/estructura más cercana a Laravel moderno.

### 5) Providers
- **`app/Providers/AppServiceProvider.php`**: firmas con tipos de retorno (`void`).
- **`app/Providers/AuthServiceProvider.php`**: simplificado al formato moderno (sin `GateContract` en `boot`).
- **`app/Providers/EventServiceProvider.php`**: simplificado al formato moderno.
- **`app/Providers/RouteServiceProvider.php`**: simplificado; mantiene constante `HOME` y carga `routes/web.php` (compatibilidad). El enrutado principal queda en `bootstrap/app.php`.

### 6) Middleware
- **`app/Http/Middleware/Authenticate.php`** migrado para extender `Illuminate\Auth\Middleware\Authenticate` y redirigir a `login.index`.
- **`app/Http/Middleware/RedirectIfAuthenticated.php`** migrado a firma moderna (`Request`, `Response`, soporte de guards).
- **`app/Http/Middleware/VerifyCsrfToken.php`** actualizado a clase base `Middleware` (nomenclatura actual).
- **`app/Http/Kernel.php`** actualizado con estructura de middleware groups/aliases (se conserva como referencia; el bootstrap nuevo usa configuración en `bootstrap/app.php`).

### 7) Modelo y autenticación
- **`app/User.php`** migrado al formato moderno:
  - Extiende `Illuminate\Foundation\Auth\User as Authenticatable`.
  - Usa `Notifiable`.
  - `casts()` definido como método (estilo moderno).
  - Se agregó cast `password => hashed`.
- **`app/Http/Controllers/LoginController.php`**: removido import no usado (`Input`) y actualizado a facades explícitas.

### 8) Excepciones y consola
- **`app/Exceptions/Handler.php`** migrado a API moderna (`register()` + `Throwable`).
- **`app/Console/Kernel.php`** migrado a firmas modernas (`schedule/commands`) y carga `routes/console.php`.

### 9) Controladores
- **`app/Http/Controllers/Controller.php`** simplificado a controlador base abstracto (compatible con Laravel 13).
- Controladores de recursos actualizados para compatibilidad con el estilo de middleware de Laravel 11+:
  - `BackController`, `UserController`, `DepartamentoController`, `VehiculoController`, `InventarioController`, `ComunicacionController`, `PermisoController`.
  - Implementan `HasMiddleware` y definen `static middleware()`.
  - Se eliminó el patrón legacy `beforeFilter/@find` basado en `Route::getParameter(...)`.
  - Se agregó método `findModel($id)` y carga explícita en `show/edit/update/destroy`.
- Limpieza de imports legacy en controladores (`Input`, facades cortas ambiguas) y uso de facades explícitas (`Auth`, `Session`, `Redirect`, `Response`).
- Reemplazos de compatibilidad:
  - `\Request::ajax()` -> `request()->ajax()`
  - `\App::abort(404)` -> `abort(404)`
- **`PermisoController@reportePermiso`** actualizado para usar `Barryvdh\DomPDF\Facade\Pdf::loadView(...)` (API de dompdf v3).

### 10) Password reset (legacy)
- **`app/Http/Controllers/Auth/PasswordController.php`** reemplazado por stub explícito que retorna `501` y documenta que el reset de contraseña no fue migrado.
- Las rutas de password reset se mantienen apuntando al controlador legacy, pero ahora fallan de forma explícita (antes dependían de traits eliminados en Laravel moderno).
- **`app/Http/Controllers/Auth/AuthController.php`** se dejó sin cambios funcionales (legacy, no referenciado por rutas actuales).

### 11) Pruebas / tooling
- **`phpunit.xml`** actualizado al esquema de PHPUnit 11 y bootstrap `vendor/autoload.php`.

## Archivos creados
- `routes/web.php`
- `routes/console.php`
- `UPGRADE_LARAVEL_13.md` (este documento)

## Archivos con cambios principales
- `composer.json`
- `artisan`
- `index.php`
- `bootstrap/app.php`
- `config/app.php`
- `config/auth.php`
- `.env.example`
- `phpunit.xml`
- `app/User.php`
- `app/Exceptions/Handler.php`
- `app/Console/Kernel.php`
- `app/Http/Kernel.php`
- `app/Http/Controllers/Controller.php`
- `app/Http/Controllers/*` (controladores de la app)
- `app/Http/Middleware/Authenticate.php`
- `app/Http/Middleware/RedirectIfAuthenticated.php`
- `app/Http/Middleware/VerifyCsrfToken.php`
- `app/Providers/*.php`
- `app/Http/Controllers/Auth/PasswordController.php`

## Respaldo / legacy
- `app/Http/routes.php` -> renombrado a `app/Http/routes.php.legacy`.

## Pendientes recomendados (manuales)
1. **Instalar dependencias** en un entorno con Composer y acceso a paquetes:
   - `composer update` (o `composer install` tras ajustar lock).
2. **Regenerar/ajustar `composer.lock`** para Laravel 13.
3. **Revisar compatibilidad de código de dominio**:
   - Validar que todos los controladores/modelos/requests funcionen con PHP 8.2+ y Laravel 13.
   - Revisar usos de helpers/facades legacy en vistas (`Form::`, `HTML::`, etc.) y confirmarlos con `laravelcollective/html`.
4. **Revisar configuración restante** (`database.php`, `cache.php`, `queue.php`, `mail.php`, `session.php`, `filesystems.php`, `logging.php`, etc.) para alinearla completamente con Laravel 13.
5. **Migrar autenticación/reset de password** al flujo actual de Laravel (Breeze/Fortify/implementación propia moderna).
6. **Migraciones**: evaluar actualización de migraciones/seeders/factories al formato moderno.
7. **Ejecutar pruebas y smoke test**:
   - `php artisan about`
   - `php artisan route:list`
   - `php artisan test` / `vendor/bin/phpunit`
8. **Revisar frontend/build** (`gulpfile.js`, `package.json`, Elixir) ya que es tooling legacy y no fue migrado.

## Validación realizada en este cambio
- Se verificó la estructura del proyecto y versión origen (Laravel 5.1).
- Se aplicaron cambios de código/configuración para estructura Laravel 13.
- No se ejecutó `composer install/update` ni pruebas automatizadas (el entorno no fue usado para instalar dependencias).

## Actualización adicional (Blade nativo / sin laravelcollective/html)
- Se eliminó la dependencia `laravelcollective/html` de `composer.json`.
- Se eliminó el registro de `Collective\Html\HtmlServiceProvider` y los aliases `Form`/`HTML` en `config/app.php`.
- Se migraron las vistas Blade que usaban `Form::`/`HTML::` a HTML/Blade nativo:
  - `Form::open` / `Form::model` / `Form::close` -> `<form ...>`, `@csrf`, `@method(...)`.
  - `Form::text/email/password/file/hidden/textarea/select/checkbox/button` -> elementos HTML nativos con `old(...)`.
  - En formularios de edición se agregó fallback de modelo (`old('campo', $modelo->campo ?? '')`) para conservar el binding.
- Se ajustó `PermisoController` para leer checkboxes con `$request->boolean(...)` (compatible con checkbox HTML nativo).
- Verificación: no quedan referencias a `Form::`, `HTML::`, `Collective` o `laravelcollective` en `resources/views`, `config`, `app` o `composer.json`.
