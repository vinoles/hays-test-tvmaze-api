# Especificación: configuración OpenAPI con Scramble

## Objetivo

Incorporar documentación OpenAPI interactiva para la API de TVMaze mediante
Scramble, facilitando la revisión y el consumo de los endpoints sin introducir
servicios externos ni autenticación adicional.

## Contexto actual

- Aplicación Laravel 13.17 sobre PHP 8.3.
- API pública sin autenticación.
- No existe una dependencia de Swagger u OpenAPI.
- Endpoints:
  - `GET /api/series?search={search}`
  - `GET /api/series/{id}`
- Las respuestas usan `SeriesResource` y la validación usa Form Requests.

## Solución propuesta

Instalar `dedoc/scramble`, paquete open source con licencia MIT, para generar
automáticamente un documento OpenAPI desde rutas, controladores, Form Requests
y Resources.

Rutas esperadas:

- `GET /docs/api`: interfaz interactiva.
- `GET /docs/api.json`: especificación OpenAPI.

Las rutas de documentación permanecerán disponibles solo en local por defecto.
Si se habilitan fuera de local, deberán protegerse mediante autorización.

## Requisitos funcionales

1. Documentar los dos endpoints públicos de series.
2. Documentar `search` como obligatorio, string y con límites de longitud.
3. Documentar `id` como parámetro entero de ruta.
4. Reflejar la estructura de `SeriesResource`.
5. Incluir respuestas `200`, `404`, `422`, `502` y `503`.
6. Exponer el documento OpenAPI en JSON.
7. No requerir base de datos, autenticación ni servicios externos.

## Fuera de alcance

- Cambiar el contrato funcional de la API.
- Añadir autenticación o modificar la integración con TVMaze.
- Publicar la documentación en producción.

## Criterios de aceptación

- La dependencia es compatible con el proyecto.
- `/docs/api` carga en local.
- `/docs/api.json` devuelve un documento OpenAPI válido.
- Los endpoints, parámetros y respuestas principales están documentados.
- Las pruebas existentes continúan pasando.
- No se exponen las rutas fuera de local sin decisión explícita.
