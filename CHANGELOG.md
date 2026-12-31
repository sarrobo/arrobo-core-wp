# Cambios

## 2.1.0

### Nuevo
- Checklist en Herramientas → Arrobo Core: 14 puntos de seguridad, correo y optimización que se comprueban solos cada día.
- Correo de prueba, con el remitente real y el error del servidor.
- Interruptor propio para cada protección de seguridad e interruptor de emergencia (`ARROBO_CO_DISABLED`).
- HSTS activo en los sitios con HTTPS: el navegador recuerda durante 30 días que debe usar siempre la conexión segura.
- Aviso cuando la API REST está bloqueada para Ottokit, Complianz, JetEngine, WooCommerce o Contact Form 7.
- Lista de todas las opciones, con su valor actual, en Herramientas → Arrobo Core → Estado y opciones. Las nuevas aparecen solas al actualizar.

### Corregido
- El actualizador rechaza archivos rotos o que no corresponden a la versión anunciada, comprueba el sitio después de instalar y restaura la versión anterior si deja de responder.
- `?author=N` ya no revela el usuario de ingreso. Tampoco el mapa de usuarios, oEmbed, el RSS ni los errores de ingreso.
- XML-RPC queda cerrado por completo, salvo en sitios con Jetpack o WooPayments.
- Las reseñas de productos de WooCommerce ya no se cierran.
- El nombre del remitente se muestra bien cuando el sitio lleva "&" o comillas.
- El Reply-To configurado ya no reemplaza el de los formularios.
- El registro de correos muestra el remitente real y borra las entradas a los 30 días.
- La API de usuarios vuelve a funcionar para quienes editan contenido.
- La protección de `uploads` cubre todas las extensiones de PHP y Apache 2.4.
- El aviso de sesión expirada vuelve a funcionar en el panel.

### Cambia
- Las actualizaciones se buscan cada día, en lugar de cada 30.
- El registro de correos pasa a Herramientas → Arrobo Core → Correo.
- La plantilla de configuración pasa a `samples/arrobo-config.php`.
