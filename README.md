# Consulta de Afiliados

Aplicación web en PHP para consultar el estado de afiliación y generar una credencial con código QR.

## Requisitos
- PHP 7.4+ con PDO MySQL
- MySQL/MariaDB
- Servidor web (Apache/Nginx)

## Configuración
1. Crea un archivo `.env` en la raíz del proyecto con estas variables:
   ```
   DB_HOST=127.0.0.1
   DB_NAME=db_helpdesk
   DB_USER=tu_usuario
   DB_PASS=tu_password

   DB_API_HOST=127.0.0.1
   DB_API_NAME=db_api_sii
   DB_API_USER=tu_usuario
   DB_API_PASS=tu_password

   AFILIADO_QR_BASE_URL=https://xelda.cccasanare.co/view/afiliados_cre/
   ALLOW_TRUNCATE_AFL=false
   ```
2. Asegura que el usuario de base de datos tenga permisos mínimos necesarios.

## Uso
- Abre en el navegador: `http://localhost/consultafiliados/`
- Busca por matrícula, NIT o identificación.

## Endpoints
- `POST /controller/afiliadoController.php?op=consultafiliado`
- `POST /controller/afiliadoController.php?op=detalleAfiliado`

## Seguridad
- Encabezados de seguridad y CSP configurados en `index.php` y `.htaccess`.
- Validación de entrada en backend y frontend.
- Rate‑limit básico por IP en el controlador.
- Acceso directo a `config/` y `models/` bloqueado por `.htaccess`.

## Estructura
```
config/
controller/
models/
public/
view/
```

## Notas
- Para producción, habilita HTTPS y configura HSTS en el servidor.
- Los errores se registran en el log del servidor, no se muestran al usuario.
