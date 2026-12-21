# Revisión técnica — 21 de diciembre de 2026

## Cambios realizados

- Preparación de instalaciones nuevas con `.env.example` y `scripts/preparar-docker.ps1`; claves generadas localmente sin sobrescribir configuraciones existentes.
- `config.php` incluido en los archivos versionables y en la entrega; las credenciales locales permanecen excluidas.
- Puertos configurables mediante `WEB_PORT` y `PMA_PORT`.
- Espera de MySQL durante el arranque, también cuando Docker Desktop reinicia los contenedores.
- Tarifas y paquetes vinculados a sus identificadores, con compatibilidad para selecciones anteriores. Eliminar un paquete ya no impide reservar Continental/Americano ni desplaza precios entre paquetes.
- Nombres únicos para las nuevas imágenes de contenido, categorías, habitaciones y recorridos virtuales.
- Retirada de imágenes después de guardar/eliminar registros, comprobando que otras entidades no las estén utilizando.
- El formulario de contacto conserva sus campos y el token CSRF.
- Los detalles de planes actualizan únicamente su propio modal; descripciones y nombres se muestran como texto escapado.
- Texto del dashboard coherente con el cálculo por fecha de pago.
- Bloqueo HTTP de archivos ocultos y de ejecución PHP en el directorio de imágenes de Docker.
- Corrección del desbordamiento horizontal móvil: la sección de restaurante recorta el desplazamiento de su animación (`overflow-x: clip`); en pantallas de hasta 768 px el contenedor usa `calc(100% - 2rem)`; la galería de habitaciones ya no recibe un ancho inline mayor que su columna. Versiones de caché de `premium.css` y `killari.css` actualizadas.
- Empaquetado de entrega corregido: las carpetas se agregan con `-r` y los archivos sueltos en un segundo paso sin `-r`; se comprueba la integridad, se revisa el listado completo con `Rar.exe lb` y se borra el RAR si aparece contenido prohibido. `.dockerignore` excluye `extensiones/vendor` para construir siempre desde `extensiones/composer.lock`.
- Documentación de instalación actualizada y sin contraseñas locales.

## Limpieza

Eliminadas seis vistas del dashboard anterior, sin referencias desde las rutas o plantillas activas:

```text
app/Vistas/Admin/paginas/modulos/calendario.php
app/Vistas/Admin/paginas/modulos/mejorHabitacion.php
app/Vistas/Admin/paginas/modulos/peorHabitacion.php
app/Vistas/Admin/paginas/modulos/top.php
app/Vistas/Admin/paginas/modulos/ultimasReservas.php
app/Vistas/Admin/paginas/modulos/ultimosUsuarios.php
```

El dashboard vigente está en `app/Vistas/Admin/paginas/inicio.php`. `ventas.php` sigue usado por Reservas. Las dependencias de Composer, los recursos referenciados y los datos históricos no son archivos basura.

## Verificación

- Construcción Docker y validación de configuración Compose correctas. El contexto de construcción ya no incluye `extensiones/vendor`; Composer instala las dependencias desde el lock.
- Suite de integración: **46/46** comprobaciones, incluida concurrencia entre dos procesos, tarifas por ID y conservación de imágenes referenciadas. Ejecutada en la instalación habitual y de nuevo sobre una instalación limpia extraída del RAR; bases temporales eliminadas.
- Suite HTTP/CRUD (`tests/funcional.php`): **80/80** comprobaciones en un proyecto Docker independiente. Cubre formularios con sesión/CSRF, 11 páginas y 10 listados administrativos, permisos de empleado, altas/ediciones/eliminaciones de contenido y habitaciones, subidas y limpieza de imágenes, perfil, testimonios, aprobación, consulta de reservas del huésped, reprogramación sin alterar el importe y pagos con efectivo/Yape/Plin. Sin avisos ni errores PHP en los registros.
- Navegador (Playwright): login administrativo (11 páginas) y de cliente, modal de perfil, búsqueda, reserva con plan por ID, pago en efectivo, confirmación administrativa y reserva visible en el perfil; token CSRF presente en contacto.
- Móvil con el CSS final a 390 px: `/`, `/perfil`, `/habitacion-tipo-standar`, `/habitacion-tipo-especial` y `/habitacion-tipo-suite` tienen `scrollWidth == innerWidth` (390/390; antes 421/390 en portada y perfil). También es exacto a 360 y 320 px en portada, perfil y habitación. La galería mide 388 px dentro de su columna de 388 px y ya no recibe estilo inline de ancho. Capturas revisadas sin recortes.
- Sintaxis de PHP comprobada en la construcción; 22 archivos JavaScript propios y scripts PowerShell comprobados.
- `composer validate`: correcto. `composer audit --no-dev`: sin avisos de vulnerabilidad conocidos en las dependencias instaladas al consultar.
- RAR final en `entrega/` (373 entradas, ~27 MB): verificado con `Rar.exe lb`, sin `extensiones/vendor`, `.env`, `config.local.php`, `ACCESOS-DOCKER.local.md`, `respaldos-docker`, `entrega` ni temporales. Extraído en una carpeta limpia e instalado con proyecto y puertos aislados (8084/8085): `.env` generado, imagen construida desde el lock, tres servicios saludables, `verificar.php` sin fallos, integración 46/46 y CSS versionado servido.
- Respaldo SQL e imágenes actuales guardado en `respaldos-docker/20261221-091509/`, con manifiesto de integridad.

## Alcance pendiente

- SMTP y acceso real con Google requieren las credenciales del propietario. No se afirma que se hayan enviado correos a cuentas externas ni completado OAuth.
- Yape/Plin se validan como registro y confirmación manual de pagos; no se efectúan transferencias bancarias.
- Calendario, Entradas, Salidas, Limpieza y Reportes siguen como módulos «Pronto», no implementados.
- La publicación y el enlace de GitHub requieren elegir el repositorio del propietario.

El RAR es una instalación reproducible con SQL inicial. El respaldo privado conserva el estado de los volúmenes actuales.
