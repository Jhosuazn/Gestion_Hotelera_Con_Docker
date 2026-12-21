# Killari B&B — Sistema de gestión de hotel

Sitio público y panel administrativo en PHP 8.2, MySQL 8.4 y Apache, organizados en una estructura MVC dentro de `app/`. Incluye Docker Compose y phpMyAdmin.

## Inicio rápido con Docker

Requisitos: Docker Desktop iniciado con contenedores Linux e Internet para descargar imágenes, dependencias y recursos CDN.

Desde PowerShell, dentro de la carpeta del proyecto:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\preparar-docker.ps1
docker compose up -d --build --wait --wait-timeout 300
docker compose exec web php scripts/crear-demo-docker.php
```

El primer comando crea `.env` con claves aleatorias si no existe. El último crea un administrador y un cliente verificado y muestra sus claves; ejecútalo una sola vez por instalación. Las cuentas existentes se conservan.

- Sitio: <http://localhost:8080/>
- Panel: <http://localhost:8080/backend/>
- phpMyAdmin: <http://localhost:8081/> (usuario y clave MySQL de `.env`).

Guía completa: [DOCKER.md](DOCKER.md). Correcciones, limpieza y resultados de pruebas: [REVISION.md](REVISION.md).

## Instalación alternativa con Apache/XAMPP

- Sitio: <http://localhost/reservas-hotel/>
- Administración: <http://localhost/reservas-hotel/backend/>
- Configuración base: `config.php` (valores por defecto y lectura de variables de entorno).
- Configuración local: copiar `config.local.example.php` a `config.local.php` y completar las credenciales. `config.local.php` no se comparte ni se versiona; también se pueden definir variables de entorno con los mismos nombres.

## Estructura

| Carpeta o archivo | Contenido |
| --- | --- |
| `index.php`, `backend/index.php` | Puntos de entrada del sitio público y del panel administrativo. |
| `.htaccess` | Enrutamiento de URL públicas y del panel hacia `app/`, reescritura de recursos (`vistas/...`, `backend/vistas/...`, `ajax/...`, `backend/ajax/...`) y bloqueo HTTP 403 de carpetas internas. |
| `app/` | Núcleo compartido: `bootstrap.php`, conexión PDO, seguridad/CSRF/sesiones, cuentas y tokens, reservas transaccionales, correo, migraciones y Google OAuth. |
| `app/Controladores/Cliente/` y `app/Controladores/Admin/` | Controladores del sitio público y del panel, separados por interfaz; `ruta.controlador.php` es compartido. |
| `app/Vistas/Cliente/` y `app/Vistas/Admin/` | Plantillas PHP, páginas, estilos, JavaScript e imágenes de cada interfaz. Las imágenes de contenido y las fotos de perfil viven en `app/Vistas/Admin/img/` y se sirven por `/backend/vistas/img/...`. |
| `app/Ajax/Cliente/` y `app/Ajax/Admin/` | Endpoints AJAX públicos y del panel (protegidos por sesión y CSRF). |
| `app/Modelos/` | Modelos de datos con PDO, compartidos por ambos lados. |
| `backend/` | Solo contiene `index.php`; el resto del panel vive en `app/Controladores/Admin/` y `app/Vistas/Admin/`. |
| `scripts/migrar.php` | Migración idempotente de la base (columnas, índices, claves foráneas y tablas nuevas). |
| `tests/` | Pruebas de integración/concurrencia y HTTP/CRUD en entornos aislados. |
| `extensiones/` | Composer y dependencias instaladas (PHPMailer, Google API, Guzzle). |
| `database/` | SQL original de instalación; no es una copia actual de la base de datos. |

### Separación Cliente / Admin

Ambas interfaces comparten el núcleo de `app/`, los modelos y la configuración, pero mantienen controladores, vistas y AJAX separados en subcarpetas `Cliente/` y `Admin/`. Las URL existentes (`vistas/...`, `backend/vistas/...`, `ajax/...`, `backend/ajax/...`) se conservan mediante `.htaccess`, de modo que el HTML, CSS, JavaScript e imágenes guardadas en la base de datos siguen funcionando sin cambios.

Las reglas de negocio compartidas (precios, disponibilidad, cancelaciones, pagos, cuentas y seguridad) viven en la raíz de `app/` para que el sitio y el panel no se contradigan.

## Instalación y migración

1. Requisitos: PHP 8.2 o superior con `pdo_mysql`, `curl`, `gd` y `mbstring`; MySQL/MariaDB; Apache con `mod_rewrite` y `AllowOverride All` en la carpeta del proyecto.
2. Crear `config.local.php` con la base de datos, `URL_SITIO`, SMTP y, si corresponde, Google OAuth y QR de Yape/Plin.
3. **Hacer una copia de seguridad de la base actual.**
4. Ejecutar la migración (es idempotente y se puede repetir):

   ```bash
   php scripts/migrar.php
   ```

   Añade columnas e índices, convierte fechas `0000-00-00` a `NULL` marcando esas reservas como canceladas (sin borrar filas), crea `tokens_cuenta`, `limites_acceso` y `reserva_eventos`, y agrega claves foráneas cuando no hay huérfanos. No reimportar `database/reservas-hotel.sql` sobre la base real.

## Configuración pendiente del propietario

- **Correo (SMTP):** con `SMTP_ACTIVO=false` no se envían verificaciones, recuperaciones ni avisos de reserva; el registro por correo queda deshabilitado con un aviso claro. Para habilitarlo, configurar `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`, `SMTP_PORT`, `SMTP_SEGURO`, `MAIL_REMITENTE` y `MAIL_CONTACTO`.
- **Google OAuth:** el botón solo aparece si se definen `GOOGLE_CLIENT_ID` y `GOOGLE_CLIENT_SECRET`; la identidad se verifica en el servidor.
- **Pagos:** el flujo vigente es efectivo en recepción (queda pendiente hasta que el administrador confirme) y transferencias manuales Yape/Plin. Se habilitan cuando `PAGO_TELEFONO` y `PAGO_TITULAR` están configurados; si además `YAPE_QR`/`PLIN_QR` apuntan a un archivo válido dentro de `vistas/img` (por ejemplo `img/pagos/yape.png`), se muestra el QR. Si una billetera no tiene QR configurado, se indica el pago directo al celular. Toda transferencia queda «por confirmar» hasta que el administrador la valide.
- **Módulos «Pronto»:** Calendario, Entradas, Salidas, Limpieza y Reportes siguen como marcadores; no forman parte de esta etapa.

## Pruebas y entrega

La suite de integración crea y elimina una base `killari_test_*`. La suite funcional (80 comprobaciones HTTP/CRUD) crea un proyecto Docker independiente en puertos 8082/8083 y comprueba altas, ediciones, eliminaciones, imágenes, perfiles y pagos mediante HTTP.

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\verificar-docker.ps1 -Integracion
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\verificar-funcional.ps1
```

- `tests/concurrente.php` comprueba dos reservas simultáneas sobre la misma habitación.
- `scripts/respaldar-docker.ps1` guarda SQL e imágenes actuales en `respaldos-docker/`.
- `scripts/empaquetar-entrega.ps1` genera y verifica un RAR en `entrega/` (requiere WinRAR), sin credenciales locales, respaldos ni `vendor/`. Docker instala las dependencias desde `composer.lock` y `.dockerignore` excluye `extensiones/vendor` del contexto de construcción.
- `config.php` y `.env.example` se comparten; `.env`, `config.local.php` y `ACCESOS-DOCKER.local.md` permanecen privados.
- El RAR contiene el SQL de instalación. Los datos actuales del hotel viven en los volúmenes y se conservan en el respaldo privado.

La instalación local existente utiliza la base de datos configurada en `config.local.php` (o en las variables de entorno). El SQL de `database/` se conserva como material original de instalación; no debe reimportarse sobre los datos actuales para ejecutar el sistema.
