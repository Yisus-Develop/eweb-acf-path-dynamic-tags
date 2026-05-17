# EWEB - ACF Path Dynamic Tags

## Resumen

`EWEB - ACF Path Dynamic Tags` amplía los Dynamic Tags de Elementor para leer campos ACF mediante rutas (`path`) incluyendo estructuras anidadas de Group y Repeater.

## Tags registrados

- `ACF Path: Text`
- `ACF Path: URL`
- `ACF Path: Image URL`

## Funcionalidad principal

- Resolución por ruta con notación de punto (`grupo.subcampo`).
- Soporte de índice para Repeater.
- Lectura desde Options Page.
- Override de Post ID para contexto de plantillas.
- Selector automático de rutas ACF detectadas.
- Fallback de ruta manual para casos avanzados.

## Notas técnicas

- Versión actual: `1.1.3`
- WordPress: `5.0+`
- PHP: `7.4+`
- Dependencias: ACF + Elementor

## Estado de validación (AI-Vault)

- Sintaxis PHP: OK
- PHPCS: ejecutado, con deuda alta de estilo/documentación
- Tests unitarios: no disponibles todavía
