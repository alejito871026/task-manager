para hacer todo este paso, crearemos una rama partir de laram principal del proyecto, esta llama se llamra tarea_blade, y sobre esta rama haremos todo sestos cambios
Introducción
En esta sesión doble (viernes y sábado) se abordarán dos grandes bloques. En primer lugar, se realizará una inmersión profunda en el motor de plantillas Blade de Laravel, que es la herramienta que permite construir las vistas de forma limpia y reutilizable. Se explicará su sintaxis, el paso de datos, la validación de formularios y la protección CSRF.

En segundo lugar, se entrará de lleno en el Módulo IV: Seguridad, APIs y despliegue automatizado. Se cubrirán los sistemas de autenticación (Breeze), la protección con middleware, la defensa contra ataques comunes (CSRF, XSS, SQL Injection), la implementación de roles y permisos con Gates y Policies, y la creación de una API REST con endpoints, recursos y consumo de servicios externos mediante el HTTP Client.

Todos los ejemplos se basarán en el proyecto Task Manager que ya se ha venido desarrollando, y cada actividad estará pensada para que los estudiantes luego apliquen lo aprendido a sus propios proyectos de grado.

Requisito previo: Tener el proyecto Task Manager funcionando con Laravel Sail, Breeze instalado y configurado (con las rutas protegidas), y las migraciones ejecutadas.
Parte 1: Inmersión en Blade – Sintaxis, Datos y Validaciones
1.1 ¿Qué es Blade y por qué es importante?
Blade es el motor de plantillas que Laravel incluye por defecto. Permite escribir vistas con una sintaxis sencilla y potente, que se compila a código PHP puro y se almacena en caché para mejorar el rendimiento. Sus principales ventajas son:

Herencia de plantillas (layouts) con @extends y @section.
Inclusión de subvistas con @include.
Estructuras de control (@if, @foreach, @forelse, etc.) muy legibles.
Escapado automático de datos con {{ }} para prevenir XSS.
Directivas propias para formularios (@csrf, @method), sesiones (@session), etc.
Todas las vistas de Blade deben tener extensión .blade.php y se almacenan en resources/views/.

1.2 Sintaxis básica de Blade
A continuación se describen las directivas más utilizadas:

Impresión de datos
{{ $variable }} – Imprime el valor escapado (seguro para HTML).
{!! $html !!} – Imprime HTML sin escapar (usar con extrema precaución).
{{-- Comentario --}} – Comentario que no aparece en el HTML final.
Estructuras de control
<!-- Condicional if-else -->
@if ($usuario->esAdmin)
    <p>Bienvenido, administrador.</p>
@elseif ($usuario->esEditor)
    <p>Bienvenido, editor.</p>
@else
    <p>Bienvenido, usuario normal.</p>
@endif

<!-- Bucle foreach -->
@foreach ($tareas as $tarea)
    <p>{{ $tarea->titulo }}</p>
@endforeach

<!-- Bucle forelse (con caso vacío) -->
@forelse ($tareas as $tarea)
    <p>{{ $tarea->titulo }}</p>
@empty
    <p>No hay tareas disponibles.</p>
@endforelse

<!-- Bucle for -->
@for ($i = 0; $i < 10; $i++)
    <p>Número {{ $i }}</p>
@endfor

<!-- Bucle while -->
@while ($condicion)
    <p>Ejecutando mientras condición sea verdadera.</p>
@endwhile
Inclusión de subvistas
@include('carpeta.archivo') – Incluye una vista parcial. Puede pasar datos adicionales: @include('carpeta.archivo', ['variable' => $valor]).

Herencia de layouts
Se utiliza un layout base (ej. layouts/app.blade.php) que define la estructura HTML y áreas dinámicas con @yield('nombre_seccion'). Luego, en las vistas hijas se usa @extends('layouts.app') y @section('nombre_seccion', 'contenido') o @section('nombre_seccion') ... @endsection.

Ejemplo de layout (resources/views/layouts/app.blade.php):

<html>
<head>
    <title>@yield('titulo', 'Task Manager')</title>
</head>
<body>
    <div class="contenedor">
        @yield('contenido')
    </div>
</body>
</html>
Vista hija (resources/views/tareas/index.blade.php):

@extends('layouts.app')

@section('titulo', 'Listado de Tareas')

@section('contenido')
    <h1>Tareas</h1>
    <ul>
        @foreach ($tareas as $tarea)
            <li>{{ $tarea->titulo }}</li>
        @endforeach
    </ul>
@endsection
1.3 Paso de datos del controlador a la vista
Existen varias formas de enviar datos desde el controlador a la vista. Las más comunes son:

Usando compact(): se pasa un array con los nombres de las variables. Ejemplo: return view('tareas.index', compact('tareas', 'categorias'));. Las variables deben existir en el controlador.
Usando with(): return view('tareas.index')->with('tareas', $tareas)->with('categorias', $categorias);.
Usando un array asociativo: return view('tareas.index', ['tareas' => $tareas, 'categorias' => $categorias]);.
Usando view() con ->with() encadenado.
En todos los casos, los datos estarán disponibles en la vista con el nombre de la clave o variable.

Ejemplo en el controlador TaskController (método index):

public function index() {
    $tareas = Task::with(['user', 'category'])->get();
    $categorias = Category::all();
    // Método con compact()
    return view('tareas.index', compact('tareas', 'categorias'));
}
En la vista index.blade.php se puede acceder a $tareas y $categorias directamente.

Es posible agregar más datos antes de enviar, por ejemplo, calculando estadísticas o combinando varios modelos.

1.4 Formularios en Blade: CSRF, método spoofing y validación
Los formularios son una parte esencial de cualquier aplicación. Blade facilita su creación con directivas especiales.

Protección CSRF
Laravel protege automáticamente contra ataques de falsificación de solicitudes entre sitios (CSRF) generando un token único por sesión. En cualquier formulario que use método POST, PUT, PATCH o DELETE se debe incluir la directiva @csrf, que genera un campo oculto con el token.

<form method="POST" action="{{ route('tareas.store') }}">
    @csrf
    <!-- Resto del formulario -->
</form>
Método spoofing (para PUT, PATCH, DELETE)
HTML solo soporta GET y POST. Para simular PUT, PATCH o DELETE, se usa la directiva @method('PUT') (o el verbo correspondiente).

<form method="POST" action="{{ route('tareas.update', $tarea->id) }}">
    @csrf
    @method('PUT')
    <!-- Resto del formulario -->
</form>
Mostrar errores de validación
Laravel proporciona la variable $errors en todas las vistas cuando hay errores de validación. Se puede usar @error('campo') para mostrar el mensaje de error específico de un campo.

<input type="text" name="titulo" value="{{ old('titulo') }}" class="@error('titulo') is-invalid @enderror">
@error('titulo')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
old('campo') mantiene el valor previamente ingresado después de un error de validación.
@error('campo') verifica si hay errores para ese campo específico.
$message contiene el texto del error definido en la validación.
Ejemplo completo de formulario de creación en Task Manager:

<form method="POST" action="{{ route('tareas.store') }}">
    @csrf
    <div class="mb-3">
        <label for="titulo" class="form-label">Título</label>
        <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo') }}">
        @error('titulo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Categoría</label>
        <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
            <option value="">Seleccione...</option>
            @foreach ($categorias as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nombre }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
1.5 Validación de datos en el controlador
En el controlador, se utiliza el método validate() del objeto Request para definir las reglas de validación. Si falla, Laravel redirige automáticamente atrás con los errores y los datos antiguos.

public function store(Request $request) {
    $validated = $request->validate([
        'titulo' => 'required|string|max:150|unique:tasks,titulo',
        'descripcion' => 'nullable|string',
        'fecha_limite' => 'nullable|date|after:today',
        'category_id' => 'required|exists:categories,id',
    ]);

    // Si la validación pasa, se ejecuta el código...
    $tarea = Task::create($validated + ['user_id' => auth()->id()]);
    return redirect()->route('tareas.index')->with('success', 'Tarea creada correctamente.');
}
Es posible personalizar los mensajes de error pasando un segundo parámetro al método validate() o usando archivos de idioma.

Nota: La validación es la primera línea de defensa contra datos maliciosos. Siempre se debe validar en el servidor, aunque también se haga en el cliente.
Parte 2: Módulo IV – Seguridad, Middleware y Protección contra Ataques
2.1 Sistema de autenticación con Laravel Breeze (repaso y profundización)
Como ya se instaló Breeze en la sesión anterior, ahora se profundizará en su funcionamiento interno.

Breeze proporciona controladores, vistas y rutas para registro, login, verificación de correo, restablecimiento de contraseña y gestión de perfil. Todo esto está en app/Http/Controllers/Auth/ y las vistas en resources/views/auth/.

Rutas de autenticación: Están definidas en routes/auth.php, que es incluido desde routes/web.php con require __DIR__.'/auth.php';.

Middleware de autenticación: El middleware auth (definido en app/Http/Kernel.php) verifica que el usuario esté autenticado. Si no lo está, redirige a la página de login. Se puede aplicar a rutas o grupos de rutas como ya se hizo con las rutas de tareas.

Obtener el usuario autenticado: En cualquier parte de la aplicación se puede usar auth()->user() o auth()->id(). En las vistas se puede usar {{ auth()->user()->name }}.

2.2 Middleware personalizado y control de acceso
Laravel permite crear middlewares personalizados para filtrar peticiones HTTP. Un middleware puede verificar roles, permisos, límites de tasa, etc.

Crear un middleware: php artisan make:middleware VerificarRol (dentro de Sail: ./vendor/bin/sail php artisan make:middleware VerificarRol).

En el middleware, se define la lógica en el método handle. Por ejemplo, para verificar que el usuario tenga el rol 'admin':

public function handle($request, Closure $next, $rol) {
    if (auth()->user()->rol !== $rol) {
        abort(403, 'No tienes permiso para acceder a esta sección.');
    }
    return $next($request);
}
Luego se registra en app/Http/Kernel.php (en $routeMiddleware) con un alias, por ejemplo 'verificar.rol' => \App\Http\Middleware\VerificarRol::class.

Finalmente se aplica a una ruta o grupo: Route::middleware(['auth', 'verificar.rol:admin'])->group(...);.

Este mecanismo es fundamental para controlar el acceso a recursos sensibles.

2.3 Protección contra ataques comunes
CSRF (Cross-Site Request Forgery)
Laravel protege automáticamente contra CSRF generando tokens únicos por sesión. Todos los formularios que envían datos deben incluir @csrf. Las peticiones AJAX deben incluir el token en el encabezado X-CSRF-TOKEN.

XSS (Cross-Site Scripting)
Blade escapa automáticamente el contenido de {{ }} a HTML entities, lo que previene la inyección de scripts maliciosos. Solo se debe usar {!! !!} cuando se confíe completamente en el contenido y se sepa que es HTML seguro.

SQL Injection
Eloquent y el Query Builder de Laravel utilizan prepared statements para todas las consultas, lo que las hace inmunes a la inyección SQL. Nunca se deben concatenar variables directamente en consultas SQL.

Validación de entrada
Como se vio antes, la validación con $request->validate() filtra y verifica los datos, rechazando aquellos que no cumplan las reglas. Además, se puede usar filter_var() o librerías de saneamiento para limpiar datos.

Laravel también proporciona reglas de validación como email, url, regex, etc., que ayudan a asegurar que los datos tengan el formato esperado.

2.4 Implementación de roles y permisos con Gates y Policies
Laravel ofrece dos mecanismos principales para la autorización: Gates (cierra la lógica en una sola clase, para acciones simples) y Policies (organiza la lógica por modelo, más escalable).

Definir un Gate
En App\Providers\AuthServiceProvider, en el método boot(), se define el Gate:

Gate::define('ver-tarea', function ($user, $tarea) {
    return $user->id === $tarea->user_id;
});
Luego se usa en cualquier parte: if (Gate::allows('ver-tarea', $tarea)) { ... }, o en Blade: @can('ver-tarea', $tarea) ... @endcan.

Crear una Policy
Se genera con php artisan make:policy TareaPolicy --model=Task. En la Policy se definen métodos como view, update, delete, etc. Luego se registra en AuthServiceProvider.

Ejemplo en TareaPolicy:

public function update(User $user, Task $task) {
    return $user->id === $task->user_id;
}
En el controlador, se puede usar $this->authorize('update', $tarea); para verificar permisos.

Roles y relaciones
Para implementar roles (admin, editor, usuario), se puede añadir una columna rol a la tabla users, o crear una tabla roles con relación muchos a muchos. Luego se verifica el rol en los Gates o Policies.

Un ejemplo rápido: en el Gate ver-tarea, se podría permitir a un administrador ver todas las tareas: return $user->rol === 'admin' || $user->id === $tarea->user_id;.

Parte 3: APIs REST, Endpoints, Recursos y Consumo con HTTP Client
3.1 Introducción a API REST
Una API REST (Representational State Transfer) es un conjunto de reglas para construir servicios web que permiten la comunicación entre aplicaciones mediante HTTP. Los principios fundamentales son:

Recursos: se identifican mediante URLs (ej. /api/tareas).
Métodos HTTP: GET (listar/obtener), POST (crear), PUT/PATCH (actualizar), DELETE (eliminar).
Representaciones: los datos se intercambian en formatos como JSON o XML. JSON es el más común.
Códigos de estado HTTP: 200 (OK), 201 (Creado), 400 (Solicitud incorrecta), 401 (No autorizado), 403 (Prohibido), 404 (No encontrado), 500 (Error del servidor), etc.
Sin estado: cada petición contiene toda la información necesaria; el servidor no guarda estado entre peticiones.
Laravel facilita la creación de APIs con el archivo routes/api.php, donde las rutas tienen el prefijo /api y los controladores de API generalmente no incluyen vistas, solo devuelven JSON.

3.2 Creación de endpoints con Laravel (rutas API, controladores, resources)
Rutas API: En routes/api.php se definen las rutas para la API. Se pueden agrupar con middleware como auth:sanctum para autenticación con tokens.

use App\Http\Controllers\Api\TaskController;

Route::apiResource('tareas', TaskController::class)->middleware('auth:sanctum');
apiResource genera automáticamente las rutas para los métodos estándar (index, store, show, update, destroy) pero sin las rutas de creación/edición de vistas (create, edit).

Controladores de API: Se pueden crear controladores específicos para API (php artisan make:controller Api/TaskController --api). Estos controladores devuelven respuestas JSON en lugar de vistas.

Ejemplo de método index en un controlador de API:

public function index() {
    $tareas = Task::with(['user', 'category'])->get();
    return response()->json($tareas);
}
API Resources: Permiten transformar los modelos en arrays o JSON de forma controlada, añadiendo campos adicionales, ocultando otros y estructurando la respuesta. Se crean con php artisan make:resource TareaResource.

class TareaResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'estado' => $this->estado,
            'categoria' => new CategoriaResource($this->whenLoaded('category')),
            'usuario' => new UserResource($this->whenLoaded('user')),
            'fecha_creacion' => $this->created_at->toDateString(),
        ];
    }
}
Luego en el controlador: return TareaResource::collection(Task::all()); o return new TareaResource($tarea);.

Autenticación en API: Se recomienda usar Laravel Sanctum o JWT (JSON Web Tokens). Sanctum es el paquete oficial de Laravel para autenticación con tokens, y se integra fácilmente. Para instalarlo: composer require laravel/sanctum, publicar migraciones y configuraciones, y ejecutar migraciones. Luego se usa el middleware auth:sanctum en las rutas API.

Con Sanctum, los clientes (frontend, aplicaciones móviles) envían el token en el encabezado Authorization: Bearer token.

3.3 Consumo de APIs externas con HTTP Client
Laravel proporciona un cliente HTTP basado en Guzzle, accesible mediante el facade Http. Permite consumir servicios de terceros (por ejemplo, una API de clima, pagos, etc.).

Ejemplo para obtener datos de una API externa:

use Illuminate\Support\Facades\Http;

$response = Http::get('https://api.ejemplo.com/usuarios', [
    'page' => 1,
    'limit' => 10,
]);

if ($response->successful()) {
    $datos = $response->json();
    // Procesar datos...
} else {
    // Manejar error
}
El cliente maneja automáticamente la codificación JSON y proporciona métodos como post(), put(), delete(), y permite configurar cabeceras, autenticación, etc.

Es común crear un servicio o un controlador que encapsule la lógica de consumo de la API externa, y luego inyectarlo donde se necesite.

3.4 Uso de Postman para probar APIs
Postman es una herramienta gráfica que permite probar endpoints REST de forma sencilla. Se puede configurar el método HTTP, la URL, los parámetros, los encabezados (incluyendo tokens de autenticación) y ver la respuesta en formato JSON.

Pasos para probar los endpoints de Task Manager con Postman:

Crear un usuario o iniciar sesión para obtener un token (si se usa Sanctum).
Configurar una petición GET a http://localhost/api/tareas.
Incluir el token en el encabezado Authorization: Bearer token.
Enviar la petición y ver la respuesta JSON con las tareas.
Probar POST a http://localhost/api/tareas con un cuerpo JSON (usando la opción "raw" y seleccionando JSON).
Verificar los códigos de estado HTTP (200, 201, 422, etc.).
Postman permite guardar colecciones de peticiones, lo que facilita la documentación y las pruebas.

Actividades prácticas
Actividad 1 (Viernes 10, Bloque 1 – Blade y validación)
Enunciado: En el proyecto Task Manager, se debe modificar la vista create.blade.php para que:

Muestre un mensaje de error específico para cada campo usando @error.
Mantenga el valor ingresado con old() después de un error.
Agregue una nueva regla de validación en el controlador store para que el campo titulo sea único en la tabla tasks (regla unique:tasks,titulo).
Muestre un mensaje flash de éxito después de guardar la tarea.
Entregable: Captura de pantalla del formulario con errores y del mensaje de éxito, y código actualizado en el repositorio.

Actividad 2 (Viernes 10, Bloque 2 – Middleware y roles)
Enunciado: Se debe crear un middleware VerificarRol que verifique que el usuario tenga el rol 'admin'.

Agregar una columna rol a la tabla users mediante una migración.
Asignar el rol 'admin' a un usuario existente (ej. el usuario con ID 1) usando Tinker o un Seeder.
Crear el middleware y registrarlo en Kernel.php con el alias rol.
Aplicar el middleware a la ruta tasks.create (o a todo el grupo de tareas) para que solo los administradores puedan crear tareas.
Probar que un usuario sin rol 'admin' recibe un error 403 al intentar acceder a la creación.
Entregable: Captura de pantalla del error 403 y código del middleware en el repositorio.

Actividad 3 (Sábado 11, Bloque 1 – API REST con Sanctum)
Enunciado: Se debe implementar una API REST para el modelo Task utilizando Sanctum.

Instalar y configurar Laravel Sanctum (publicar migraciones, configurar config/sanctum.php, ejecutar migraciones).
Crear un controlador Api/TaskController con los métodos index, store, show, update, destroy.
Definir las rutas en routes/api.php usando Route::apiResource('tareas', TaskController::class)->middleware('auth:sanctum');.
Crear un TaskResource para transformar la salida (incluir campos como id, titulo, estado, categoria.nombre).
Probar los endpoints con Postman, autenticándose con un token generado al iniciar sesión (usar el endpoint /api/login o generar el token manualmente en Tinker).
Entregable: Colección de Postman exportada (JSON) y código del controlador y resource en el repositorio.

Actividad 4 (Sábado 11, Bloque 2 – Consumo de API externa con HTTP Client)
Enunciado: Se debe consumir una API pública (por ejemplo, https://jsonplaceholder.typicode.com/posts) y mostrar los datos en una nueva vista posts.

Crear un controlador PostsController con un método index que use Http::get() para obtener los posts.
Crear una ruta GET /posts que apunte a ese controlador.
En la vista, recorrer los posts y mostrarlos en una tabla (id, título, cuerpo).
Manejar errores (si la API no responde, mostrar un mensaje amigable).
Entregable: Código del controlador y vista, y captura de pantalla mostrando los posts obtenidos.

Actividad 5 (Sábado 11, Bloque 3 – JWT y autenticación en API)
Enunciado: Reemplazar la autenticación con Sanctum por JWT (usando el paquete tymon/jwt-auth).

Instalar el paquete JWT: composer require tymon/jwt-auth y publicar la configuración.
Generar la clave secreta: php artisan jwt:secret.
Modificar el middleware de autenticación en config/auth.php para usar jwt como guard.
Crear un controlador AuthController con métodos login (retorna token JWT), logout, me (usuario autenticado).
Actualizar las rutas API para que usen JWT.
Probar en Postman: obtener un token y usarlo para acceder a los endpoints protegidos.
Entregable: Código del controlador JWT y capturas de pantalla de las peticiones en Postman con token.

Entregable final del módulo (ambos días)
Repositorio de GitHub con todos los cambios: Blade avanzado, middlewares, roles, API con Sanctum/JWT, consumo de API externa.
Colección de Postman exportada (para API).
Documentación actualizada (README.md) explicando cómo probar la API y los endpoints disponibles.
Capturas de pantalla de las pruebas realizadas (formularios, errores, respuestas JSON).
Cierre y preparación para la siguiente sesión
Al finalizar el sábado, los estudiantes habrán cubierto los siguientes temas:

Blade avanzado: layouts, directivas, paso de datos, validación y mensajes de error.
Seguridad: middlewares personalizados, protección CSRF, XSS, SQL Injection.
Autorización: Gates y Policies con roles básicos.
Creación de una API REST con Sanctum y recursos.
Consumo de APIs externas con HTTP Client.
Uso de Postman para pruebas de API.
Introducción a JWT como alternativa a Sanctum.
En la próxima sesión (viernes 17 y sábado 18 de julio) se abordará el despliegue automatizado con GitHub Actions y Render, así como la integración de todos los conceptos en una aplicación completa con seguridad y API.

Es fundamental que los estudiantes suban todos los cambios a sus repositorios y documenten adecuadamente cada paso, ya que el informe final del seminario debe incluir estas implementaciones.

Guía elaborada para el seminario "Desarrollo de Aplicaciones Web en Laravel con Enfoque RAD"

Corporación de Estudios Tecnológicos del Norte del Valle - COTECNOVA

Fecha de publicación: 7 de julio de 2026

Documento completo para las sesiones del viernes 10 y sábado 11 de julio.











-------------------------------------------------------------------------



para esta parte del trabajo crearas una rama a partir de la rama creada en el paso anterior, esta rama se peude llamar tarea_api, y sobre esta rama haras todos los cambios que se describen a continuacion

Introducción
Esta guía tiene como propósito introducir a los estudiantes en el desarrollo de APIs REST con Laravel, utilizando como base el proyecto Task Manager que han estado construyendo. Se explicarán los conceptos fundamentales de una API, los endpoints, los métodos HTTP, los códigos de estado, y se implementarán los endpoints para el modelo Task con autenticación mediante JWT (JSON Web Tokens).

Al finalizar, los estudiantes podrán probar sus endpoints con Postman, realizando operaciones GET, POST, PATCH, PUT y DELETE, además de manejar transacciones y respuestas JSON correctamente.

Esta guía servirá como un "abrebocas" para el Módulo IV, donde se profundizará en seguridad, despliegue y consumo de APIs externas.

Requisitos previos: Tener el proyecto Task Manager funcionando con Laravel Sail, Breeze instalado y configurado, y las migraciones ejecutadas. Se asume que el lector ya está familiarizado con los conceptos básicos de Laravel (rutas, controladores, modelos, Eloquent).
Parte 1: Conceptos fundamentales de API REST
1.1 ¿Qué es una API?
Una API (Application Programming Interface) es un conjunto de definiciones y protocolos que permiten que dos aplicaciones se comuniquen entre sí. En el contexto web, una API REST es un servicio que expone recursos a través de URLs y utiliza métodos HTTP para realizar operaciones sobre ellos.

Las APIs son esenciales para la integración entre sistemas, permitiendo que aplicaciones móviles, frontend en JavaScript, o incluso otros servidores, consuman datos y funcionalidades de una aplicación Laravel.

1.2 Principios de REST
REST (Representational State Transfer) se basa en seis principios fundamentales:

Cliente-Servidor: Separación de responsabilidades.
Sin estado (Stateless): Cada petición contiene toda la información necesaria; el servidor no guarda estado entre peticiones.
Cacheable: Las respuestas pueden ser almacenadas en caché para mejorar el rendimiento.
Interfaz uniforme: Uso consistente de recursos, métodos HTTP y códigos de estado.
Sistema por capas: La arquitectura puede tener capas intermedias (proxy, balanceadores).
Código bajo demanda (opcional): El servidor puede enviar código ejecutable al cliente.
En la práctica, una API REST se caracteriza por:

Recursos identificados por URLs (ej. /api/tareas).
Métodos HTTP que indican la operación: GET (listar/obtener), POST (crear), PUT/PATCH (actualizar), DELETE (eliminar).
Representaciones en formato JSON (o XML).
Códigos de estado HTTP para indicar el resultado: 200 (OK), 201 (Creado), 400 (Solicitud incorrecta), 401 (No autorizado), 403 (Prohibido), 404 (No encontrado), 500 (Error del servidor).
Laravel facilita la creación de APIs con el archivo routes/api.php y controladores específicos.

1.3 Diferencias entre API web y API REST
En Laravel, las rutas web (en routes/web.php) devuelven vistas HTML, mientras que las rutas API (en routes/api.php) devuelven JSON. Las rutas API tienen el prefijo /api por defecto.

Las APIs REST suelen ser consumidas por clientes que no son navegadores (aplicaciones móviles, SPA, servicios externos), mientras que las rutas web son para usuarios humanos que interactúan con una interfaz gráfica.

Parte 2: Preparación del entorno para la API
2.1 Verificación del proyecto Task Manager
Antes de comenzar, asegúrese de que el proyecto Task Manager esté funcionando correctamente con Sail. Ejecute en la terminal (dentro de la carpeta del proyecto):

./vendor/bin/sail up -d
Verifique que los contenedores estén corriendo con docker ps. También asegúrese de que las migraciones estén ejecutadas y que haya datos en las tablas categories y tasks.

2.2 Instalación de herramientas necesarias
Para probar la API, se utilizará Postman, una herramienta gráfica para probar endpoints. Si no lo tiene instalado, descárguelo desde postman.com.

Alternativamente, se puede usar curl en la terminal, pero Postman es más amigable para principiantes.

2.3 Habilitación de autenticación con JWT
Para proteger nuestra API, utilizaremos JWT (JSON Web Tokens). JWT es un estándar abierto que permite transmitir información de forma segura entre partes. En Laravel, el paquete tymon/jwt-auth es el más popular.

Instalación del paquete JWT:

./vendor/bin/sail composer require tymon/jwt-auth
Publicar la configuración:

./vendor/bin/sail php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
Generar la clave secreta JWT:

./vendor/bin/sail php artisan jwt:secret
Este comando generará una clave aleatoria en el archivo .env (variable JWT_SECRET).

Configurar el guard de autenticación: En config/auth.php, modifique el guard api para que use jwt como driver:

'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'api' => [
        'driver' => 'jwt',
        'provider' => 'users',
        'hash' => false,
    ],
],
De esta forma, las rutas protegidas con auth:api utilizarán JWT.

Parte 3: Creación de endpoints para el modelo Task
3.1 Controlador API para Task
Crearemos un controlador específico para la API. Aunque podríamos reutilizar el controlador web, es mejor separarlos para mantener la lógica clara.

./vendor/bin/sail php artisan make:controller Api/TaskController --api
El flag --api genera un controlador con métodos para operaciones CRUD sin los métodos create y edit (que son para vistas).

Abra el archivo app/Http/Controllers/Api/TaskController.php y edítelo como se indica a continuación.

3.2 Implementación de los métodos del controlador
Se implementarán los métodos index, store, show, update y destroy. Todos devolverán respuestas JSON con los códigos de estado apropiados.

Método index (listar tareas)
public function index()
{
    $tareas = Task::with(['category', 'user'])->get();
    return response()->json($tareas, 200);
}
Este método obtiene todas las tareas con sus relaciones y devuelve un JSON con código 200 (OK).

Método store (crear tarea)
public function store(Request $request)
{
    $validated = $request->validate([
        'titulo' => 'required|string|max:150',
        'descripcion' => 'nullable|string',
        'fecha_limite' => 'nullable|date|after:today',
        'category_id' => 'required|exists:categories,id',
    ]);

    $tarea = Task::create([
        'titulo' => $validated['titulo'],
        'descripcion' => $validated['descripcion'],
        'fecha_limite' => $validated['fecha_limite'] ?? null,
        'category_id' => $validated['category_id'],
        'user_id' => auth()->id(),
        'estado' => 'pendiente',
    ]);

    return response()->json($tarea, 201);
}
Se valida la entrada, se crea la tarea asignando el usuario autenticado, y se devuelve la tarea creada con código 201 (Creado).

Método show (mostrar una tarea)
public function show($id)
{
    $task = Task::with(['category', 'user'])->findOrFail($id);
    return response()->json($task, 200);
}
El modelo Task se inyecta automáticamente mediante el route model binding. Se cargan las relaciones y se devuelve el JSON.

Método update (actualizar tarea)
public function update(Request $request, $id)
{
    // Obtén la tarea con las relaciones (opcional)
    $task = Task::findOrFail($id);

    // Validación (sin cambios)
    $validated = $request->validate([
        'titulo' => 'sometimes|string|max:150',
        'descripcion' => 'nullable|string',
        'fecha_limite' => 'nullable|date|after:today',
        'category_id' => 'sometimes|exists:categories,id',
        'estado' => 'sometimes|in:pendiente,en_progreso,completada',
    ]);

    // (Opcional) Verifica autorización manualmente
    $user = auth()->user();
    $isAdmin = $user && $user->rol === 'admin';
    if (! $isAdmin && $user->id !== $task->user_id) {
        return response()->json(['error' => 'No autorizado'], 403);
    }

    $task->update($validated);

    return response()->json($task->fresh()->load(['category', 'user']), 200);
}
Se verifica autorización (solo el dueño o admin pueden actualizar). Se validan los campos (usando sometimes para permitir actualizaciones parciales). Se actualiza y se devuelve la tarea actualizada.

Método destroy (eliminar tarea)
public function destroy($id)
{
    $task = Task::findOrFail($id);

    // (Opcional) Verifica autorización
    $user = auth()->user();
    $isAdmin = $user && $user->rol === 'admin';
    if (! $isAdmin && $user->id !== $task->user_id) {
        return response()->json(['error' => 'No autorizado'], 403);
    }

    $task->delete();

    return response()->json(null, 204);
}
Se elimina la tarea y se devuelve una respuesta vacía con código 204 (Sin contenido).

3.3 Definición de rutas API
En el archivo routes/api.php, se deben registrar las rutas del controlador. Se usará apiResource para generar las rutas estándar, y se aplicará el middleware auth:api para proteger los endpoints.

use App\Http\Controllers\Api\TaskController;

Route::apiResource('tareas', TaskController::class)->middleware('auth:api');
Esto generará las siguientes rutas:

GET /api/tareas → index
POST /api/tareas → store
GET /api/tareas/{id} → show
PUT /api/tareas/{id} → update
DELETE /api/tareas/{id} → destroy
Todas requieren autenticación JWT a través del middleware auth:api.

Parte 4: Autenticación JWT – Login y Registro
4.1 Controlador de autenticación
Se necesita un controlador que maneje el registro y el login, y que devuelva un token JWT al usuario autenticado.

./vendor/bin/sail php artisan make:controller Api/AuthController
En app/Http/Controllers/Api/AuthController.php, implemente los métodos:

Método register (registro de usuario)
public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'rol' => 'user', // por defecto
    ]);

    $token = auth()->login($user);
    return $this->respondWithToken($token);
}
Método login (inicio de sesión)
public function login(Request $request)
{
    $credentials = $request->only(['email', 'password']);

    if (!$token = auth()->attempt($credentials)) {
        return response()->json(['error' => 'Credenciales incorrectas'], 401);
    }

    return $this->respondWithToken($token);
}
Método me (obtener usuario autenticado)
public function me()
{
    return response()->json(auth()->user());
}
Método logout (cerrar sesión)
public function logout()
{
    auth()->logout();
    return response()->json(['message' => 'Sesión cerrada correctamente']);
}
Método auxiliar respondWithToken
protected function respondWithToken($token)
{
    return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer',
        'expires_in' => auth()->factory()->getTTL() * 60
    ]);
}
4.2 Rutas de autenticación en la API
En routes/api.php, agregue las rutas públicas (sin autenticación) para registro y login:

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Y las rutas protegidas para logout y obtener el usuario:

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
});
Parte 5: Pruebas de la API con Postman
5.1 Configuración de Postman
Abra Postman y cree una nueva colección llamada "Task Manager API". Dentro de la colección, defina variables de entorno (opcional) para la URL base, por ejemplo {{base_url}} = http://localhost/api.

También cree una variable token que se actualizará después del login.

5.2 Probar el registro de usuario
Cree una nueva petición POST a http://localhost/api/register (o {{base_url}}/register).

En el cuerpo (Body), seleccione raw y formato JSON. Envíe:

{
    "name": "Usuario Prueba",
    "email": "prueba@email.com",
    "password": "password123",
    "password_confirmation": "password123"
}
Si todo es correcto, recibirá un token JWT en la respuesta.

5.3 Probar el login
Cree una petición POST a http://localhost/api/login con el cuerpo:

{
    "email": "prueba@email.com",
    "password": "password123"
}
Recibirá un token de acceso. Copie ese token.

5.4 Configurar autenticación Bearer Token en Postman
En la pestaña Authorization de la petición, seleccione Bearer Token y pegue el token copiado. Así, las siguientes peticiones a rutas protegidas incluirán automáticamente el token en el encabezado Authorization.

Para no copiar el token cada vez, guarde el token en una variable de entorno de Postman. En la pestaña "Tests" de la petición de login, agregue:

if (pm.response.code === 200) {
    const response = pm.response.json();
    pm.environment.set("token", response.access_token);
}
Luego, en las peticiones protegidas, use Bearer {{token}} en la sección de autorización.

5.5 Probar endpoints de tareas
Con el token configurado, realice las siguientes peticiones:

GET /api/tareas
Listar todas las tareas. Debería obtener un arreglo JSON con las tareas.

POST /api/tareas
Crear una nueva tarea. En el cuerpo JSON, envíe:

{
    "titulo": "Mi primera tarea API",
    "descripcion": "Esta tarea fue creada desde Postman",
    "fecha_limite": "2026-08-01",
    "category_id": 1
}
La respuesta debería ser la tarea creada con código 201.

GET /api/tareas/{id}
Obtener una tarea específica (reemplace {id} con un ID existente).

PUT /api/tareas/{id}
Actualizar completamente una tarea. Envíe todos los campos (o use PATCH para actualización parcial). Ejemplo:

{
    "titulo": "Tarea actualizada",
    "estado": "completada"
}
DELETE /api/tareas/{id}
Eliminar una tarea. La respuesta debería ser 204 sin contenido.

Parte 6: Transacciones y manejo de errores en la API
6.1 Transacciones en Laravel
Las transacciones permiten agrupar varias operaciones de base de datos en una sola unidad atómica. Si alguna falla, todas las operaciones se deshacen.

Ejemplo: al crear una tarea, también podríamos querer registrar un log. Se puede usar DB::transaction():

use Illuminate\Support\Facades\DB;

public function store(Request $request)
{
    $validated = $request->validate([...]);

    $tarea = DB::transaction(function () use ($validated) {
        $tarea = Task::create([...]);
        // Registrar algún log o acción adicional
        return $tarea;
    });

    return response()->json($tarea, 201);
}
Si ocurre alguna excepción dentro de la transacción, se revierte automáticamente.

6.2 Manejo de errores y excepciones
En las APIs, es importante devolver respuestas coherentes cuando ocurren errores. Laravel maneja excepciones globalmente en app/Exceptions/Handler.php. Puede personalizar las respuestas para que siempre devuelvan JSON en lugar de HTML.

Ejemplo de manejo de excepción en el controlador para evitar errores 500 genéricos:

try {
    $tarea = Task::findOrFail($id);
    // ...
} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
    return response()->json(['error' => 'Tarea no encontrada'], 404);
}
Parte 7: Aplicación a los proyectos de los estudiantes
7.1 Adaptación a otras entidades
Los estudiantes deben replicar la misma estructura para su entidad principal (por ejemplo, Hotel, Producto, Ticket). Deben:

Crear un controlador API para su modelo.
Definir rutas en routes/api.php.
Implementar validación y autorización similar.
Probar con Postman.
La lógica de autorización (solo dueño o admin) debe adaptarse según los roles que hayan definido.

7.2 Consideraciones sobre roles
En sus proyectos, pueden tener roles como admin, cliente, vendedor, etc. Deben ajustar las Policies o Gates para reflejar los permisos adecuados.

Por ejemplo, un admin puede ver/editar/eliminar todos los registros, mientras que un usuario normal solo los propios.

Parte 8: Errores
8.1 Errores comunes
En el archivo app/Http/Controllers/Api/TaskController.php ,deben agregar:

__DIR__.'/../routes/api.php',
Para incluir el archivo de rutas del API.
Entregable de esta actividad
Código completo: Controladores, rutas, migraciones (si añadieron campos adicionales).
Colección de Postman: Exportar la colección con todas las peticiones (registro, login, CRUD de tareas).
Capturas de pantalla: De cada tipo de petición mostrando el código de estado y la respuesta JSON.
Documentación: En el README del repositorio, explicar cómo probar la API (endpoints, autenticación, ejemplos).
Subir todo al repositorio de GitHub en una rama llamada feature/api-rest.

Cierre y preparación para el Módulo IV
En esta guía se han cubierto los fundamentos de las APIs REST en Laravel, desde la instalación de JWT, creación de endpoints, autenticación y pruebas con Postman. Los estudiantes ahora tienen una base sólida para:

Construir APIs para sus propios proyectos.
Entender los conceptos de seguridad que se tratarán en el Módulo IV (middlewares, Gates, Policies).
Integrar sus aplicaciones con servicios externos mediante HTTP Client.
En la próxima sesión se profundizará en la seguridad, el control de acceso granular, el consumo de APIs externas y el despliegue automatizado.