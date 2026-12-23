# TruequeRD - Guía de Despliegue en Producción (Production Deployment Manual)

Este documento detalla los requerimientos, pasos de instalación, hardening de seguridad y configuración de servidores web (Apache / Nginx) para poner en producción la plataforma **TruequeRD**.

---

## 1. Requerimientos del Servidor

* **Sistema Operativo:** Ubuntu 22.04 / 24.04 LTS, Debian 12, AlmaLinux 9 o CloudLinux (cPanel).
* **PHP:** Versión **8.2 o superior**.
* **Extensiones PHP Requeridas:**
  * `pdo_mysql` (Conexión transaccional a la base de datos)
  * `gd` (Compresión y conversión nativa de imágenes a WebP)
  * `fileinfo` (Detección rigurosa de tipos MIME en subidas)
  * `mbstring` (Procesamiento UTF-8 para nombres y municipios dominicanos)
  * `curl` (Llamadas a Evolution API / Meta WhatsApp Cloud API)
  * `openssl` (Tokens CSRF, cifrado de sesiones y hashes de seguridad)
* **Base de Datos:** MySQL 8.0+ o MariaDB 10.4+ con soporte `utf8mb4_unicode_ci` e InnoDB.
* **Certificado SSL/TLS:** Obligatorio para PWA, Service Workers y cookies `Secure`.

---

## 2. Estructura de Directorios y Permisos

```bash
# Directorio raíz del proyecto
cd /var/www/truequerd

# Asignar propietario al usuario del servidor web (ej. www-data en Ubuntu/Debian)
sudo chown -R www-data:www-data /var/www/truequerd

# Permisos seguros: directorios 755, archivos 644
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;

# Permisos de escritura específicos para almacenamiento y subidas
sudo chmod -R 775 storage/
sudo chmod -R 775 storage/uploads/
sudo chmod -R 775 storage/logs/
```

---

## 3. Configuración del Servidor Web

### Opción A: Apache 2.4 (VirtualHost Recomendado)

Asegúrate de tener activos los módulos `mod_rewrite`, `mod_headers` y `mod_ssl`:
```bash
sudo a2enmod rewrite headers ssl
```

Archivo de configuración `/etc/apache2/sites-available/truequerd.conf`:

```apache
<VirtualHost *:80>
    ServerName truequerd.com
    ServerAlias www.truequerd.com
    Redirect permanent / https://truequerd.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName truequerd.com
    ServerAlias www.truequerd.com
    
    # DocumentRoot apuntando a la carpeta raíz del proyecto
    # (El .htaccess raíz enruta automáticamente hacia /public y protege /app, /config, /storage/logs)
    DocumentRoot /var/www/truequerd

    <Directory /var/www/truequerd>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Certificados SSL Let's Encrypt
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/truequerd.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/truequerd.com/privkey.pem

    # Logs de acceso y errores
    ErrorLog ${APACHE_LOG_DIR}/truequerd_error.log
    CustomLog ${APACHE_LOG_DIR}/truequerd_access.log combined
</VirtualHost>
```

### Opción B: Nginx + PHP-FPM

Archivo de configuración `/etc/nginx/sites-available/truequerd`:

```nginx
server {
    listen 80;
    server_name truequerd.com www.truequerd.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name truequerd.com www.truequerd.com;

    root /var/www/truequerd/public;
    index index.php;

    ssl_certificate /etc/letsencrypt/live/truequerd.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/truequerd.com/privkey.pem;

    # Encabezados de Seguridad
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Permissions-Policy "camera=(), microphone=(), geolocation=(self)" always;

    # Entrega directa de assets estáticos y PWA
    location ~* \.(css|js|webp|png|jpg|jpeg|gif|svg|ico|woff2|webmanifest|json)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
        try_files $uri =404;
    }

    # Bloquear acceso a código fuente y carpetas de configuración
    location ~ ^/(config|app|database|storage/logs|\.git|\.env) {
        deny all;
        return 404;
    }

    # Front Controller Rewrite
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Procesador PHP-FPM
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 4. Inicialización de la Base de Datos

En el servidor de base de datos MySQL/MariaDB:

```sql
CREATE DATABASE IF NOT EXISTS `truequerd_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'truequerd_user'@'localhost' IDENTIFIED BY 'TuPasswordSeguroRD2026!';
GRANT ALL PRIVILEGES ON `truequerd_db`.* TO 'truequerd_user'@'localhost';
FLUSH PRIVILEGES;
```

Importar el esquema relacional y las semillas oficiales dominicanas:

```bash
# 1. Esquema relacional (18 tablas InnoDB)
mysql -u truequerd_user -p truequerd_db < database/schema.sql

# 2. Semillas dominicanas (32 provincias, 85 municipios, 32 puntos seguros y admin)
mysql -u truequerd_user -p truequerd_db < database/seeds_rd.sql
```

---

## 5. Configuración de Variables de Entorno (`.env`)

Copiar el archivo de plantilla a `config/.env`:

```bash
cp config/.env.example config/.env
```

Editar `config/.env` con credenciales reales:
* `APP_ENV=production`
* `APP_DEBUG=false`
* `APP_URL=https://truequerd.com`
* `APP_SECRET=<generar_cadena_aleatoria_64_chars>`
* `DB_HOST=127.0.0.1`
* `DB_NAME=truequerd_db`
* `DB_USER=truequerd_user`
* `DB_PASS=TuPasswordSeguroRD2026!`
* `WHATSAPP_DRIVER=evolution_api` (o `cloud_api`)
* `WHATSAPP_API_URL=https://api.tu-instancia-whatsapp.com`
* `WHATSAPP_API_TOKEN=tu_token_secreto`
* `WHATSAPP_INSTANCE_ID=truequerd`

---

## 6. Automatización de Mantenimiento (Cron Job)

Agregar al crontab del usuario del sistema (`crontab -e`):

```cron
# Ejecutar mantenimiento de TruequeRD cada hora:
# - Expira solicitudes M2 vencidas y desactiva "Disponible Hoy"
# - Purga códigos OTP obsoletos
# - Rota logs si superan 10 MB
0 * * * * /usr/bin/php /var/www/truequerd/scripts/cron.php >> /var/www/truequerd/storage/logs/cron.log 2>&1
```

O si utilizas un servicio de Webhook externo (ej. EasyCron, cPanel Cron Job):
```bash
0 * * * * curl -s "https://truequerd.com/scripts/cron.php?token=TU_APP_SECRET" > /dev/null 2>&1
```

---

## 7. Cuenta de Acceso Inicial para Administradores

* **Teléfono Administrador Semilla:** `+18095550000`
* **Acceso:** Ir a `https://truequerd.com/login`, ingresar `8095550000`, recibir el código OTP de 6 dígitos en WhatsApp e ingresar.
* Una vez logueado, aparece la insignia superior **Admin** que da acceso inmediato al panel en `https://truequerd.com/admin`.
