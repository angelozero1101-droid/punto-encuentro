<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Punto de Encuentro

Sistema de pedidos para restaurante hecho con Laravel 12, Blade, Bootstrap 5 y MySQL.

### Instalación local con XAMPP

1. En XAMPP, inicia MySQL.
2. En phpMyAdmin, crea una base llamada `puntoencuentro` con cotejamiento `utf8mb4_unicode_ci`.
3. Configura `.env` con `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=puntoencuentro`, `DB_USERNAME=root` y la contraseña MySQL local.
4. Desde la carpeta del proyecto ejecuta:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Abre `http://127.0.0.1:8000`. Solo en entorno local, el usuario inicial de demostración es `admin@puntoencuentro.com` con clave `admin123`; cámbiala después del primer acceso. El seeder omite esta cuenta en producción. Para producción, crea la primera cuenta administrativa con una contraseña fuerte y única mediante un procedimiento seguro del hosting; no uses la cuenta de demostración.

### Publicar el código en GitHub

1. En GitHub, crea un repositorio nuevo. Para un proyecto aún en desarrollo, elige **Private**. No agregues README, licencia ni `.gitignore` desde GitHub, porque este proyecto ya incluye esos archivos.
2. Abre PowerShell en `C:\puntoencuentro` y ejecuta:

```powershell
git init -b main
git add .
git status --short
```

Antes de confirmar, revisa la lista: no debe incluir `.env`, archivos `.env.*` salvo `.env.example`, `vendor`, `node_modules`, APK ni datos de producción. Si aparece un archivo privado, no ejecutes el `commit`; corrige `.gitignore` y vuelve a revisar.

3. Si la lista está limpia, reemplaza `TU-USUARIO` por tu cuenta de GitHub:

```powershell
git commit -m "Initial commit: Punto de Encuentro"
git remote add origin https://github.com/TU-USUARIO/puntoencuentro.git
git push -u origin main
```

GitHub abrirá la autenticación en el navegador o solicitará un método de acceso autorizado. No pongas contraseñas ni tokens dentro de la URL, el código o los comandos. La APK se puede distribuir aparte como archivo de una **Release**, no hace falta incluirla en el historial del código.

Si Git pide tu nombre y correo, configura solo una vez los datos que quieres mostrar en tus commits:

```powershell
git config --global user.name "Tu nombre"
git config --global user.email "tu-correo-de-GitHub"
```

El archivo `.env` local está excluido del repositorio. En el hosting debes crear su propio `.env`, generar una clave con `php artisan key:generate` (sin reemplazar una clave ya usada por la aplicación) y configurar credenciales reales allí; nunca subas claves de aplicación, contraseñas, comprobantes ni el QR privado al repositorio. Si la base de producción está vacía, después de aplicar las migraciones crea su primer administrador por SSH con `php artisan app:create-admin`; el comando solicita el correo y pide la contraseña de forma oculta, sin escribirla en el código ni en el historial del shell.

### Aplicación nativa para Android

`android/` contiene una aplicación Android nativa (Java), no una WebView. Incluye carta con búsqueda, opciones de platos, carrito, checkout, ubicación para delivery, pago con Yape o efectivo, envío del comprobante y seguimiento del pedido. La aplicación y la tienda web comparten la carta, el inventario y las reglas de pedidos del servidor Laravel.

Para compilarla, abre `android/` en Android Studio y ejecuta `app > Tasks > build > assembleDebug`, o desde PowerShell:

```powershell
cd C:\puntoencuentro\android
.\gradlew.bat assembleDebug
```

La APK de prueba queda en `android/app/build/outputs/apk/debug/app-debug.apk`. Instálala en un teléfono Android desde Android Studio o transfiriendo esa APK. El botón **Servidor** permite configurar el dominio HTTPS de Laravel; inicialmente usa `https://pixora2026.store`.

La aplicación requiere que Laravel esté desplegado y accesible por HTTPS para consultar el menú y registrar pedidos. El host debe tener un certificado TLS válido, la migración de Laravel aplicada y acceso a los archivos públicos del menú y del QR. La API de la app incluye `GET /api/v1/menu`, `POST /api/v1/orders`, `GET /api/v1/orders/{pedido}/{token}` y `POST /api/v1/orders/{pedido}/{token}/proof`. Los importes, el stock, los límites del delivery y la verificación de pagos permanecen validados en el servidor. La APK por sí sola no aloja Laravel ni permite recibir pedidos si el servidor está apagado o aún no está publicado.

### Ubicación y delivery

Edita estos valores del `.env` para publicar la dirección, mostrar el mapa y habilitar el cálculo de delivery:

```env
RESTAURANT_ADDRESS="Dirección completa del restaurante"
RESTAURANT_LATITUDE=
RESTAURANT_LONGITUDE=
RESTAURANT_DELIVERY_RATE_PER_KM=1
RESTAURANT_WHATSAPP_NUMBER=
```

La latitud y longitud son las coordenadas del restaurante en decimal. El cliente comparte su GPS desde el checkout (o escribe las coordenadas manualmente). El servidor calcula la tarifa por distancia geodésica en línea recta; no equivale a la distancia por calles. Sin las coordenadas del local, el sistema permite recojo y deshabilita delivery. Tras cambiar `.env`, ejecuta `php artisan config:clear`.

La página pública `/ubicacion` muestra dirección y mapa cuando están configuradas. El teléfono de WhatsApp debe incluir código de país y solo dígitos.

El acceso flotante **¿Una consulta? Escríbenos** abre un chat directo de WhatsApp. Para mostrarlo, configura `RESTAURANT_WHATSAPP_NUMBER` con el código de país y solo dígitos (por ejemplo, `51987654321`) en `.env` y ejecuta `php artisan config:clear`. El mensaje se redacta en WhatsApp; el cliente lo envía desde su propia cuenta.

La carta de ejemplo agrega nuevos platos de entradas, fondos, bebidas y postres. Para incorporarlos a una base existente sin duplicados, ejecuta `php artisan db:seed --class=PlatoSeeder`.

Al agregar un plato desde la carta, su tarjeta recibe una confirmación visual breve. El historial administrativo de pedidos cambia a tarjetas legibles en pantallas pequeñas y conserva la tabla en escritorio; los cambios de estado y enlaces a detalles funcionan en ambas presentaciones.

### Administración

Inicia sesión en `/login`. El panel `/admin` requiere el rol `admin`; las cuentas comunes no reciben acceso al catálogo ni a pedidos. Desde el panel se consultan indicadores y gráficos, y se administran pedidos y platos. Para agregar platos, se puede escribir una categoría nueva, cargar una imagen o indicar una URL. Los archivos cargados se publican mediante `storage:link`.

Los pedidos permiten delivery o recojo, guardan dirección, coordenadas, distancia, subtotal y tarifa. Los precios y la tarifa se recalculan en el servidor, no se aceptan importes enviados por el navegador. El enlace de confirmación del pedido está firmado y caduca después de dos horas.

### Pagos con Yape y comprobantes

Después de respaldar la base de datos y desplegar esta versión, aplica las migraciones pendientes con `php artisan migrate --force`. Configura en el servidor `YAPE_QR_IMAGE=images/yape-qr.png`, `YAPE_PHONE` y `YAPE_RECIPIENT`; coloca el QR estático real en `public/images/yape-qr.png`. Confirma que el QR corresponda a la cuenta del restaurante y que el nombre mostrado coincida antes de aceptar pagos. El cliente ingresa el monto exacto (incluido delivery), adjunta opcionalmente una captura JPG/PNG de hasta 5 MB o la envía desde el enlace de su confirmación, que vence en 24 horas.

Los comprobantes se guardan en el disco privado `local` (`storage/app/private/yape-comprobantes`), nunca en `public/storage`. Solo un administrador autenticado puede verlos desde `/admin/pagos`, verificar o rechazar el pago. El sistema no confirma automáticamente una transferencia: el personal debe cotejar importe, destinatario y movimiento recibido en Yape antes de marcarla verificada. Verifica permisos de escritura en `storage/app/private` en el hosting.

### Control operativo del restaurante

- En `/admin/configuracion` el administrador puede ajustar WhatsApp, dirección, coordenadas, tarifa por kilómetro, titular/número Yape y subir o retirar el QR oficial. La latitud y longitud deben guardarse juntas. Estos valores se guardan en `restaurant_settings` y prevalecen sobre los valores iniciales de `.env`.
- En el catálogo, el campo **Unidades disponibles** permite definir existencias; si se deja vacío no hay límite. El sistema aparta el stock al confirmar el pedido, oculta platos agotados y restaura unidades al cancelar. Reactivar un pedido cancelado vuelve a comprobar las existencias.
- El checkout acepta indicaciones para la cocina (máximo 500 caracteres); se guardan en el pedido y aparecen en su detalle administrativo.
- `/admin/configuracion` permite pausar pedidos inmediatos, dejar habilitados los pedidos programados, definir el tiempo estimado de preparación y un radio máximo de reparto. También se pueden configurar horarios semanales; los pedidos inmediatos se pausan fuera de horario y se pueden aceptar pedidos programados dentro del horario. Los tramos que cruzan medianoche deben configurarse como horarios consecutivos en ambos días.
- Cada pedido obtiene un enlace de seguimiento con token aleatorio. El cliente puede consultar estado, hora programada y resumen sin mostrar dirección o teléfono.
- `/admin/cocina` presenta las comandas pendientes y en preparación, con acciones limitadas para iniciar y terminar la preparación. Se actualiza automáticamente cada 30 segundos y puede imprimirse desde el navegador.
- `/admin/usuarios` permite asignar cuentas existentes como administradores, cocina o clientes. Cocina solo puede ver y actualizar comandas; pagos, configuración, reportes y gestión de personal siguen protegidos para administración. El inicio de sesión ya limita intentos fallidos.
- `/admin/promociones` permite crear cupones de porcentaje o monto fijo, con compra mínima, vigencia y límite de usos. El descuento se recalcula en el servidor y se registra en el pedido; al cancelar una orden se libera el uso del cupón.
- `/admin/actividad` registra los cambios administrativos de estado, pagos, platos, configuración, promociones y roles.
- El panel consulta nuevos pedidos cada 30 segundos mientras está abierto. El sonido es opcional y requiere que el administrador lo active; no es una notificación en segundo plano.
- `/admin/reportes` permite consultar hasta 366 días, con ventas diarias, pedidos, ticket promedio y platos más vendidos, y exportar un CSV compatible con Excel. Solo cuenta pedidos no cancelados; Yape cuenta después de verificarse. Los informes no sustituyen la conciliación de caja.
- `/admin/inventario` administra ingredientes, existencias y recetas por plato. Las cantidades se descuentan al confirmar un pedido; los platos con ingredientes insuficientes dejan de mostrarse y no pueden comprarse. Al cancelar el pedido se restauran las cantidades registradas en su instantánea; al reabrirlo se comprueba la disponibilidad antes de volver a descontar.
- Desde el catálogo se configuran variantes y extras con costo adicional. El checkout valida cada opción y conserva una copia de las opciones/precios en el pedido.
- `/admin/zonas-delivery` permite definir zonas activas con tarifa y distancia máxima. Si hay zonas activas, el cliente selecciona una; el servidor vuelve a comprobar la distancia y tarifa. Sin zonas configuradas, se conserva el cálculo general por kilómetro.
- Los clientes con sesión iniciada pueden acumular puntos cuando el pedido se marca entregado y, si pagaron con Yape, después de verificar el pago. Los puntos no se otorgan a pedidos cancelados ni a pagos Yape pendientes; el canje y su reembolso al cancelar quedan registrados. La regla inicial es configurable desde `/admin/configuracion`.
- La web incluye manifiesto y service worker para ofrecer instalación en Android desde el navegador compatible cuando se usa HTTPS. Sin conexión solo se muestra una página informativa: no se guardan pedidos ni se promete un menú offline actualizado.

Las últimas mejoras agregan migraciones para seguimiento/programación, registro administrativo, cupones y roles. En el servidor aplica `php artisan migrate --force` después de subir los archivos y realizar un respaldo. Mantén `APP_DEBUG=false`, usa HTTPS y configura correctamente el alcance del dominio/subcarpeta para el service worker.

El caché predeterminado usa la base de datos y el proyecto incluye la migración de la tabla `cache`; no es necesario cambiar `config/cache.php` si esa migración se ejecutó en el hosting. Si se cambia a caché de archivos, primero verifica permisos de escritura en `storage/framework/cache/data`.

La API oficial de WhatsApp no está integrada ni activada; el botón de contacto solo abre un mensaje preparado en la aplicación WhatsApp del cliente. Las recetas, horarios, zonas y reglas de fidelidad quedan inicialmente sin activar o con valores configurables y deben adaptarse a la operación real del restaurante. Las ubicaciones compartidas y la distancia se calculan en línea recta, no siguiendo calles.

### Pruebas

```bash
php artisan test
```

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
