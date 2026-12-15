# Plan de implementación

## Fase 1: instalación y configuración

- Confirmar la versión compatible de `dedoc/scramble` para Laravel 13.
- Instalar la dependencia con Composer.
- Configurar título, descripción y versión de la API.
- Mantener el acceso restringido al entorno local por defecto.

## Fase 2: contrato generado

- Generar el documento OpenAPI desde las rutas actuales.
- Revisar la inferencia de parámetros desde los Form Requests.
- Revisar `SeriesResource`, especialmente `rating`, `network`, `web_channel`,
  `schedule`, `externals` e `image`.
- Añadir metadatos solo donde la inferencia no sea suficiente.
- Verificar los códigos de error contra el comportamiento actual.

## Fase 3: validación

- Probar `/docs/api`.
- Validar `/docs/api.json` como documento OpenAPI válido.
- Añadir pruebas de disponibilidad y contenido mínimo.
- Ejecutar las pruebas relevantes y Pint si se modifican archivos PHP.

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|---|---|
| Tipos incompletos en estructuras externas | Añadir esquemas explícitos solo en esos campos |
| Acceso en producción | Mantener autorización local por defecto |
| Incompatibilidad de Composer | Confirmar restricciones antes de instalar |
| Contrato desactualizado | Verificar la especificación junto con las pruebas |
