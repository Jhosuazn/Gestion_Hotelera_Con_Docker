# Killari B&B — instalación y operación con Docker

## 1. Requisitos y primer inicio

- Docker Desktop con motor Linux/WSL 2 iniciado.
- Puertos 8080 y 8081 disponibles.
- Internet para descargar imágenes, Composer y recursos externos de la interfaz.

En PowerShell, dentro de la carpeta del proyecto:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\preparar-docker.ps1
docker compose config --quiet
docker compose up -d --build --wait --wait-timeout 300
docker compose ps
```

`preparar-docker.ps1` crea `.env` desde `.env.example` con claves MySQL aleatorias. Si `.env` ya existe, lo conserva. En Linux/macOS, copia `.env.example` a `.env` y completa `MYSQL_PASSWORD` y `MYSQL_ROOT_PASSWORD` antes de arrancar.

Docker instala las dependencias fijadas en `extensiones/composer.lock`. No es necesario tener PHP, Composer, XAMPP ni `vendor/` en la computadora receptora. `.dockerignore` excluye `extensiones/vendor`, por lo que la imagen se construye siempre desde el lock aunque exista `vendor/` local. La compilación verifica extensiones y sintaxis PHP.

La primera inicialización importa `database/reservas-hotel.sql`. Después se ejecuta la migración idempotente para disponer de las 17 tablas. El SQL histórico conserva algunos registros huérfanos; la migración avisa y no los elimina. Nunca reimportes ese SQL encima de una base que ya estés usando.

## 2. Accesos

| Servicio | Dirección |
| --- | --- |
| Sitio | http://localhost:8080/ |
| Administración | http://localhost:8080/backend/ |
| phpMyAdmin | http://localhost:8081/ |

Las claves MySQL están en `.env`: `MYSQL_USER` y `MYSQL_PASSWORD` sirven para phpMyAdmin. No son las claves del panel del hotel.

Para crear cuentas de demostración en una instalación nueva:

```powershell
docker compose exec web php scripts/crear-demo-docker.php
```

Crea `demodocker` y `demo.docker@example.test`, con contraseñas aleatorias mostradas al ejecutar el comando. Guarda esas claves localmente. Si ya existen, se detiene sin modificarlas. Las credenciales de esta computadora pueden estar en `ACCESOS-DOCKER.local.md`, que no se entrega ni se publica.

Para cambiar los puertos de una instalación, define `WEB_PORT` y `PMA_PORT` en `.env` y vuelve a ejecutar `docker compose up -d --wait`. La URL pública se adapta al puerto web. Evita usar puertos ocupados por otra aplicación.

## 3. Persistencia y aislamiento

```text
localhost:8080 -> web (Apache/PHP) -> db:3306 (MySQL)
localhost:8081 -> phpMyAdmin -----^        |
                                      mysql_data
web -> imagenes_admin (fotos y contenido subido)
```

- MySQL no publica un puerto en Windows. La red `datos` es interna.
- Los volúmenes del proyecto habitual son `killari-docker_mysql_data` y `killari-docker_imagenes_admin`.
- El código entra en la imagen; para aplicar cambios hay que reconstruirla.
- `config.local.php` y `.env` no entran en la imagen. Compose pasa las variables necesarias.
- La cookie `KILLARI_DOCKER_SESSION` distingue esta aplicación de XAMPP.
- El arranque espera a MySQL también después de reiniciar Docker Desktop.
- `docker compose down` conserva los volúmenes. **No uses `down -v` en el proyecto del hotel:** elimina sus datos.

```powershell
docker compose stop
docker compose start
docker compose logs --tail=100 web db phpmyadmin
docker compose up -d --build --wait --wait-timeout 300
```

Cambiar las claves `MYSQL_*` en `.env` no cambia las claves de una base ya inicializada. Conserva los valores actuales o coordina el cambio dentro de MySQL; no elimines el volumen para resolver un error de acceso.

## 4. Integraciones y alcance

### Correo

Para habilitar registro, verificación, recuperación, contacto y avisos, configura `SMTP_ACTIVO=true`, `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `SMTP_SEGURO`, `MAIL_REMITENTE`, `MAIL_RESPONDER` y `MAIL_CONTACTO`. El remitente debe estar autorizado por tu proveedor. Con SMTP desactivado se puede usar la cuenta demo verificada, pero no registrar cuentas nuevas por correo.

### Google

Configura `GOOGLE_CLIENT_ID` y `GOOGLE_CLIENT_SECRET`. Autoriza como redirección `http://localhost:8080/` (o el puerto web configurado). El botón aparece cuando ambas claves están disponibles. El acceso real requiere un cliente OAuth del propietario.

### Pagos

Efectivo queda pendiente hasta la confirmación administrativa. Yape/Plin son transferencias manuales: configura `PAGO_TELEFONO` y `PAGO_TITULAR`. Opcionalmente, `YAPE_QR=img/pagos/yape.png` y `PLIN_QR=img/pagos/plin.png` muestran las imágenes correspondientes. Usa los QR del titular configurado. Sin QR se indica la transferencia al celular. Registrar un número de operación no valida ni mueve dinero; el administrador confirma el abono.

Los paquetes de reserva se leen de la base y se vinculan por ID. Crear o eliminar un plan no altera el precio de otro. Continental y Americano funcionan aunque no existan paquetes adicionales. El recargo vigente por personas adicionales se aplica una vez por estadía, como en el cálculo original.

### Módulos existentes

Sitio, habitaciones, reservas/pagos, perfiles, dashboard, administradores, huéspedes, categorías, planes, banners, testimonios, recorrido y restaurante. Calendario, Entradas, Salidas, Limpieza y Reportes siguen identificados como «Pronto»: no son módulos implementados. El estado «En limpieza» del dashboard se deduce de una salida de hoy; no representa una tarea de limpieza registrada.

## 5. Pruebas reproducibles

### Estado del entorno y reglas de negocio

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\verificar-docker.ps1 -Integracion
```

Revisa conexión, tablas, rutas, imágenes, permisos y phpMyAdmin. La suite de integración crea una base `killari_test_*`, comprueba cuentas, tarifas, reservas, pagos, imágenes y concurrencia y la elimina al finalizar.

Para revisar accesos y listados con tus cuentas:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\verificar-docker.ps1 -Login -Cliente
```

Las credenciales se solicitan de forma interactiva. Nunca se sustituyen las cuentas existentes.

### Altas, ediciones, eliminaciones e imágenes mediante HTTP

```powershell
docker compose build web
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\verificar-funcional.ps1
```

Crea un proyecto exclusivo `killari-revision-*` con base `killari_revision_*`, volúmenes separados y puertos 8082/8083. Prueba 80 comprobaciones: formularios con cookies/CSRF reales, permisos, listados, CRUD de contenido, subidas, habitaciones, empleados, perfil, testimonios y reservas con efectivo/Yape/Plin. No hace transferencias. Al terminar elimina solamente los contenedores y volúmenes de ese proyecto de pruebas.

`-Conservar` deja ese entorno para inspección; imprime su nombre. No reutilices el entorno para guardar datos reales. `tests/funcional.php` rechaza ejecutarse sobre la base habitual. Las pruebas HTTP no reemplazan la revisión visual de JavaScript en navegador.

## 6. Respaldos

Haz el respaldo durante una pausa de operaciones para que las fotos y los datos sean consistentes:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\respaldar-docker.ps1
```

Crea una carpeta fechada dentro de `respaldos-docker/` con `hotel.sql`, `imagenes.tar.gz` e `integridad.csv`. La exportación se genera dentro de Linux y se copia como archivo, evitando conversiones de codificación de PowerShell. El respaldo contiene datos privados; está excluido de Git y del RAR de entrega.

Para restaurar, usa una instalación separada, conserva `.env` de esa instalación, importa `hotel.sql` desde phpMyAdmin y restaura el archivo de imágenes en `/var/www/html/app/Vistas/Admin/`. Ajusta el propietario a `www-data:www-data` y comprueba las rutas antes de usarla. No importes un respaldo sobre una instalación activa sin haber guardado su estado anterior.

## 7. Entrega y GitHub

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\empaquetar-entrega.ps1
```

Requiere WinRAR. Genera y comprueba un RAR en `entrega/` con código, recursos, SQL inicial, configuración de ejemplo, instrucciones y pruebas. Empaqueta carpetas y archivos en pasos separados, revisa el listado con `Rar.exe lb` y elimina el archivo si detecta contenido prohibido. No incluye `.env`, `config.local.php`, accesos locales, respaldos, `vendor/` ni temporales. El receptor sigue el inicio rápido del README.

`config.php` debe incluirse en Git: solo lee variables y valores de configuración. `.gitignore` excluye las claves locales. Antes de compartir el repositorio revisa qué archivos se van a publicar. El enlace de GitHub se obtiene cuando el propietario cree o indique su repositorio; no se inventa una URL.

El RAR corresponde a una instalación nueva con el SQL inicial; no contiene los volúmenes de Docker ni reproduce automáticamente las cuentas y reservas de esta computadora. El respaldo privado conserva ese estado actual.

## 8. Problemas frecuentes

- **Motor Docker no disponible:** abre Docker Desktop o ejecuta `docker desktop start`.
- **Puertos ocupados:** configura `WEB_PORT`/`PMA_PORT` y vuelve a crear los servicios.
- **MySQL no saludable:** revisa `docker compose logs db`; espera a la importación inicial y comprueba las claves del volumen.
- **Cambios de código invisibles:** ejecuta `docker compose up -d --build --wait`.
- **Imágenes diferentes a las de la carpeta:** el volumen conserva las fotos guardadas desde el panel. Reconstruir no lo sobrescribe.
- **Cuenta de XAMPP no aparece:** el SQL inicial es histórico, no una exportación reciente de XAMPP. Usa las cuentas demo de Docker.
- **Sin estilos o scripts:** comprueba Internet y el acceso a los CDN.
- **Correo o Google no disponibles:** completa la integración correspondiente y vuelve a crear web.

Resultados de esta revisión: [REVISION.md](REVISION.md).
