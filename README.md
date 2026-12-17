# TVMaze API

Aplicación Laravel para consultar y consumir la API externa de TVMaze.
El proyecto no requiere una base de datos local.

## Requisitos

- Docker Desktop o un runtime compatible con Docker Compose.
- Git.
- `make`.

El flujo recomendado usa Laravel Sail. No es necesario instalar PHP ni
Composer en el equipo host.

## Instalación desde cero

```bash
git clone https://github.com/vinoles/hays-test-tvmaze-api.git tvmaze-api
cd tvmaze-api
make bootstrap
```

`make bootstrap`:

1. Instala las dependencias PHP usando la imagen oficial de Composer para Sail.
2. Crea `.env` desde `.env.example` si todavía no existe.
3. Construye la imagen de Sail.
4. Inicia el servicio Docker `tvmaze`.
5. Genera `APP_KEY` únicamente si falta.

No ejecuta migraciones ni arranca una base de datos.

La aplicación queda disponible en [http://localhost:8000](http://localhost:8000)
por defecto. El puerto publicado puede cambiarse mediante
`FORWARD_APP_PORT` en `.env`.

### Dominio local opcional

Si prefieres acceder al proyecto con `tvmaze.local`, añade el dominio al
archivo `/etc/hosts`:

```bash
sudo sh -c "echo '127.0.0.1 tvmaze.local' >> /etc/hosts"
```

Después puedes abrir [http://tvmaze.local:8000](http://tvmaze.local:8000).
El puerto `8000` es necesario porque es el puerto publicado por Docker por
defecto. Si cambias `FORWARD_APP_PORT`, utiliza ese mismo puerto en la URL.

## API externa

El backend expone una API propia para que el frontend no dependa directamente
del formato de TVMaze. La aplicación usa el cliente HTTP de Laravel y un macro
`Http::tvmaze()` que centraliza la URL base, timeout, cabecera JSON y reintentos.

Variables disponibles en `.env`:

```dotenv
TVMAZE_API_URL=https://api.tvmaze.com
TVMAZE_TIMEOUT=10
TVMAZE_RETRIES=2
TVMAZE_RETRY_DELAY=100
TVMAZE_RUN_INTEGRATION_TESTS=false
```

No se requiere Laravel Sanctum: estos endpoints son públicos y el ejercicio no
incluye autenticación ni usuarios.

### Documentación OpenAPI con Scramble

La API se documenta automáticamente con `dedoc/scramble` a partir de sus rutas,
controladores, Form Requests y Resources. En el entorno local están disponibles:

- [Interfaz interactiva](http://localhost:8000/docs/api): documentación para
  explorar y probar los endpoints.
- [Especificación OpenAPI JSON](http://localhost:8000/docs/api.json): contrato
  generado para herramientas y consumidores de la API.

Scramble documenta las rutas bajo `/api` y restringe la documentación al entorno
local por defecto. Para validar o exportar el documento desde Sail:

```bash
make artisan cmd="scramble:export --path=/tmp/tvmaze-api.json --fail-on-unknown"
```

La documentación no requiere base de datos ni servicios externos adicionales.

![Documentación OpenAPI de TVMaze API](docs/images/api-docs.png)

### Estructura principal

```text
app/
├── Exceptions/                    Errores traducidos de TVMaze
├── Http/
│   ├── Controllers/Api/Series/     Acciones HTTP de la API
│   ├── Requests/Api/Series/        Validación de entrada
│   └── Resources/Api/Series/       Contrato JSON de salida
└── Services/                       Integración con TVMaze
tests/
├── Feature/Series/                 Contrato observable de los endpoints
├── Integration/                    Peticiones reales opt-in
└── Unit/                           Lógica de normalización y errores
```
### Buscar series

```bash
curl "http://localhost:8000/api/series?search=girls" \
  -H "Accept: application/json"
```

El parámetro `search` es obligatorio y debe tener entre 2 y 100 caracteres.
Una búsqueda sin resultados devuelve `200` con `data: []`.

### Endpoints y respuestas

| Método | Endpoint | Descripción |
|---|---|---|
| `GET` | `/api/series?search=girls` | Busca series por texto |
| `GET` | `/api/series/{id}` | Consulta el detalle de una serie |

Las respuestas exitosas usan el envelope `data`. Una búsqueda devuelve una
colección y el detalle devuelve un único objeto:

```json
{
  "data": {
    "id": 139,
    "name": "Girls",
    "genres": ["Drama", "Romance"],
    "rating": 6.7
  }
}
```

### Consultar el detalle de una serie

```bash
curl "http://localhost:8000/api/series/139" \
  -H "Accept: application/json"
```

Los errores de validación devuelven `422`, una serie inexistente devuelve `404`,
un límite de peticiones del proveedor conserva `429`, los errores de
comunicación devuelven `503` y una respuesta externa inválida devuelve `502`.

Todos los errores usan el formato:

```json
{
  "message": "Descripción del error."
}
```

Cada endpoint tiene un controlador invocable independiente dentro del dominio
`Series`: una clase, una acción y una única responsabilidad.

Los tests de feature simulan TVMaze para ser deterministas. Existe además un
test de integración opcional que realiza una petición real. La suite global
(`make test`) descubre también este test, pero lo omite por defecto porque es
opt-in. Para ejecutarlo explícitamente mediante Make:

```bash
make test-integration
```

El comando habilita `TVMAZE_RUN_INTEGRATION_TESTS=true` únicamente para esa
ejecución. Si se ejecuta Artisan directamente dentro del contenedor:

```bash
TVMAZE_RUN_INTEGRATION_TESTS=true php artisan test tests/Integration
```

## Comandos diarios

El Makefile sigue las convenciones comunes usadas en el proyecto Veetri, pero
solo incluye comandos aplicables a este proyecto:

| Comando | Descripción |
|---|---|
| `make help` | Muestra todos los comandos disponibles |
| `make up` | Inicia Sail en segundo plano |
| `make down` | Detiene y elimina los contenedores |
| `make restart` | Reinicia Sail |
| `make shell` | Abre una shell en el contenedor `tvmaze` |
| `make logs` | Sigue los logs del contenedor |
| `make test` | Ejecuta todos los tests |
| `make test-unit` | Ejecuta los tests unitarios |
| `make test-feature` | Ejecuta los tests funcionales |
| `make test-integration` | Ejecuta el test opt-in contra TVMaze |
| `make test-filter filter=ExampleTest` | Ejecuta tests filtrados |
| `make artisan cmd="route:list"` | Ejecuta un comando Artisan |
| `make composer cmd="show"` | Ejecuta un comando Composer |
| `make sail cmd="ps"` | Ejecuta un comando directo de Sail |

### Troubleshooting

- **El puerto 8000 está ocupado:** define otro valor en
  `FORWARD_APP_PORT` y vuelve a ejecutar `make up`.
- **Problemas de permisos:** comprueba que `WWWUSER` y `WWWGROUP` coincidan
  con tu usuario y grupo del host.
- **El contenedor no arranca:** ejecuta `make logs` y, si es necesario,
  reconstruye con `make build-no-cache`.
- **La API no responde:** confirma que el contenedor está activo con
  `make sail cmd="ps"` y revisa `TVMAZE_API_URL`.
- **Necesitas limpiar la configuración cacheada:** ejecuta
  `make artisan cmd="config:clear"`.
- **El test de integración falla por red o límite de TVMaze:** la suite normal
  no depende de internet; ejecuta la integración solo cuando el proveedor esté
  disponible y respete su límite de peticiones.

## Configuración Docker

El único servicio Compose es `tvmaze`. `APP_SERVICE=tvmaze` permite que
`vendor/bin/sail` dirija sus comandos al servicio renombrado.

Los puertos publicados siguen la convención `FORWARD_*` de Veetri:

| Variable | Valor por defecto | Uso |
|---|---:|---|
| `FORWARD_APP_PORT` | `8000` | Puerto HTTP del host hacia el puerto 80 del contenedor |
| `FORWARD_VITE_PORT` | `5174` | Puerto Vite del host hacia el puerto 5173 del contenedor |

Estas variables sobrescriben únicamente los puertos del host; no cambian los
puertos internos del contenedor.

Sesiones y cache usan almacenamiento de archivos, y las colas se ejecutan de
forma síncrona. Estas opciones evitan que el arranque dependa de SQLite u otro
motor de base de datos.

## Licencia

Este proyecto usa la licencia definida por el repositorio.
