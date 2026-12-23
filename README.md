# Ecosistema HappiCasaRD

Monorepo oficial del ecosistema **HappiCasaRD** para la República Dominicana: un **Hub principal** y **cinco aplicaciones web progresivas (PWA)** construidas con **PHP 8.2+ puro (MVC propio)**, **MariaDB/MySQL (PDO nativo)**, **HTML5/CSS3 modular (Material Design 3)** y **JavaScript ES6+ Vanilla**, orientadas al cuidado, economía circular, innovación abierta y movilidad compartida.

---

## Tabla de Contenidos

- [Mapa del Ecosistema](#mapa-del-ecosistema)
- [Estructura del Monorepo](#estructura-del-monorepo)
- [Descripción de Cada Proyecto](#descripción-de-cada-proyecto)
  - [1. Hub Principal (`happicasard/`)](#1-hub-principal-happicasard)
  - [2. CuidadoresRD (`cuidadoresrd/`)](#2-cuidadoresrd-cuidadoresrd)
  - [3. AmorPeludoRD (`amorpeludord/`)](#3-amorpeludord-amorpeludord)
  - [4. TruequeRD (`truequerd/`)](#4-truequerd-truequerd)
  - [5. Banco de Ideas RD (`banco-ideas/`)](#5-banco-de-ideas-rd-banco-ideas)
  - [6. RutasRD (`rutasrd/`)](#6-rutasrd-rutasrd)
- [Arquitectura y Estándar Técnico Compartido](#arquitectura-y-estándar-técnico-compartido)
- [Estándares de Seguridad, UX e Higiene (Anti-AI Slop)](#estándares-de-seguridad-ux-e-higiene-anti-ai-slop)
- [Instalación y Arranque Local](#instalación-y-arranque-local)
  - [Requisitos](#requisitos)
  - [Clonación y Bases de Datos](#clonación-y-bases-de-datos)
  - [Importación de Esquemas y Migraciones SQL](#importación-de-esquemas-y-migraciones-sql)
  - [Configuración de Entorno (`config/.env`)](#configuración-de-entorno-configenv)
- [Despliegue en Producción (Linux / cPanel)](#despliegue-en-producción-linux--cpanel)
- [Estado Actual y Pendientes](#estado-actual-y-pendientes)
- [Documentación Interna y Guías](#documentación-interna-y-guías)

---

## Mapa del Ecosistema

| Módulo | Carpeta | URL Local (XAMPP) | Staging (`mangoapp.co`) | Base de Datos | Sesión Aislada | Color Primario (`tokens.css`) | Contenedor / Superficie |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Hub Principal** | `happicasard/` | `http://localhost/proyectos/happicasa/happicasard/` | `https://mangoapp.co/happicasard/` | *(Estático HTML/CSS/JS)* | — | `#D4AF37` (Dorado identidad) | `#FBF3D5` / `#1C1917` |
| **CuidadoresRD** | `cuidadoresrd/` | `http://localhost/proyectos/happicasa/cuidadoresrd/public/` | `https://mangoapp.co/cuidadoresrd/` | `care_db` | `CARE_SESSID` | `#0F4C81` (Azul clínico) | `#DBEAFE` / `#F8F6F2` |
| **AmorPeludoRD** | `amorpeludord/` | `http://localhost/proyectos/happicasa/amorpeludord/public/` | `https://mangoapp.co/amorpeludord/` | `amorpeludo_db` | `AMORPELUDO_SESSION` | `#1B4332` (Verde bosque) | `#D8EDE2` / `#F8F5EE` |
| **TruequeRD** | `truequerd/` | `http://localhost/proyectos/happicasa/truequerd/public/` | `https://mangoapp.co/truequerd/` | `truequerd_db` | `TRUEQUERD_SESSION` | `#14532D` (Verde esmeralda) | `#CEE9D5` / `#FAF8F5` |
| **Banco de Ideas RD** | `banco-ideas/` | `http://localhost/proyectos/happicasa/banco-ideas/public/` | `https://mangoapp.co/bancoideasrd/` | `banco_ideas_db` | `BANCOIDEAS_SESSID` | `#881337` (Borgoña) | `#FFE4E6` / `#F8F6F2` |
| **RutasRD** | `rutasrd/` | `http://localhost/proyectos/happicasa/rutasrd/public/` | `https://mangoapp.co/rutasrd/` | `rutasrd_db` | `RUTASRD_SESSID` | `#C62828` (Carmesí)* | `#FEE2E2` / `#F3F4F6` |

*\*Nota:* El color definitivo de **RutasRD** está pendiente de confirmación final por la cliente para diferenciarlo aún más del borgoña de **Banco de Ideas RD**.

---

## Estructura del Monorepo

```text
happicasa/
├── AGENT.md                  # Reglas maestras para agentes IA y desarrolladores
├── CONTEXTO.md               # Fuente de verdad del ecosistema
├── README.md                 # Este documento
├── .gitignore                # Excluye .env, uploads, private, *.zip, *.sql de deploy, etc.
├── deploy/                   # Destino obligatorio de artefactos .zip y .sql de despliegue (ignorado en Git)
├── happicasard/              # Hub Principal (estático + PWA)
├── cuidadoresrd/             # Vertical de cuidado de personas y Homenajes de Vida (PHP 8.2 MVC)
├── amorpeludord/             # Vertical de bienestar, servicios y rescate animal (PHP 8.2 MVC)
├── truequerd/                # Vertical de economía circular, trueque y servicios (PHP 8.2 MVC)
├── banco-ideas/              # Vertical de innovación abierta e ideas con huella SHA-256 (PHP 8.2 MVC)
└── rutasrd/                  # Vertical de carpooling interurbano seguro en RD (PHP 8.2 MVC + API REST)
```

Cada una de las **5 aplicaciones PHP** comparte la misma estructura interna limpia:

```text
<modulo>/
├── AGENT.md                  # Constitución local del módulo
├── .htaccess                 # Redirección segura hacia public/
├── config/
│   ├── env.php               # Detección de entorno y BASE_URL portable
│   └── database.php          # Conexión PDO Singleton
├── app/
│   ├── Core/                 # Autoloader, Router, Controller, Model, Database, Request, Response, Session, Csrf, View, helpers
│   ├── Controllers/          # Lógica HTTP delgada (sin SQL)
│   ├── Models/               # Consultas PDO preparadas (sin HTML)
│   ├── Services/             # ImageUploader (.webp), PrivateDocumentUploader, WhatsAppService, etc.
│   └── Views/                # Layouts, parciales y vistas por módulo
├── database/                 # schema.sql, seeds_rd.sql y migration_*.sql
├── public/                   # Único DocumentRoot expuesto públicamente
│   ├── index.php             # Front Controller único
│   ├── .htaccess             # Reescritura de URLs limpias y cabeceras
│   ├── manifest.json         # Manifiesto PWA
│   ├── service-worker.js     # Caché offline
│   ├── icons/                # Íconos PWA oficiales
│   └── assets/               # css/ (tokens, reset, layout, components, compat-m3, pages/), js/, img/
└── storage/
    ├── uploads/              # Imágenes públicas convertidas a .webp (ignorado en Git)
    └── private/              # Documentos sensibles protegidos con .htaccess Deny from all (ignorado en Git)
```

---

## Descripción de Cada Proyecto

### 1. Hub Principal (`happicasard/`)
Portal central y punto de entrada unificado al ecosistema **HappiCasaRD**.
- **Naturaleza:** Sitio estático ligero (HTML5, CSS3, JS ES6+) con soporte **PWA** completo.
- **Contenido principal:**
  - Barra superior dorada (`#D4AF37`) enfocada únicamente en las **5 plataformas**.
  - Carrusel visual con diapositivas `.webp` propias (`slide-cuidadores.webp`, `slide-amorpeludo.webp`, `slide-trueque.webp`, `slide-ideas.webp`, `slide-rutas.webp`).
  - Tarjetas descriptivas y accesos directos hacia cada vertical.
  - Sección inferior **`#pilares`** (*Lo que comparten las cinco plataformas*, incluyendo *Transparencia sin cargos ocultos*).
  - Barra inferior móvil y botón **"Instalar App"** en el footer.

### 2. CuidadoresRD (`cuidadoresrd/`)
Plataforma de cuidado de personas y acompañamiento verificado en República Dominicana.
- **Modelo de liquidación transparente (`9% / 91%`):**
  - `pago_familia = subtotal - descuento` (sin cargos sorpresa encima).
  - `9%` retenido por la plataforma y `91%` liquidado al proveedor.
- **Niveles de servicio y Homenajes:**
  - Selección múltiple de niveles de paquete con tarifa sugerida o tarifa libre personalizada.
  - **Nivel 5 (*Legado y Homenaje / Conmemoraciones*)** con `visible_on_main = false` (acceso exclusivo en `/homenajes-de-vida` con Muro Conmemorativo gratuito y solicitud de evaluación previa).
  - Bloque separado para **Homenajes de Vida (Nivel 6)** con portada dedicada (`homenajes_nivel6.webp`).
- **Seguridad y cumplimiento:**
  - Carga privada de certificados y diplomas en el perfil del proveedor (`storage/private/`).
  - Cláusula obligatoria anti-acuerdos/pagos fuera de la plataforma al crear perfil.
  - **Chat bloqueado** hasta que la reserva esté pagada o pre-pagada.
  - Vista **`/mi-perfil`** para que el cliente consulte su historial de citas y reportes recibidos.
- **Archivos SQL:** `schema.sql`, `seeds_rd.sql`, `migration_happikid_colores.sql`, `migration_nivel5_homenajes.sql`, `migration_cuidadores_mejoras.sql`.

### 3. AmorPeludoRD (`amorpeludord/`)
Plataforma integral de servicios animales verificados, adopciones responsables, rescate y donaciones estructuradas a centros veterinarios gratuitos en RD.
- **Fases integradas:**
  - **Fase 1 (Servicios Animales):** Paseadores, cuidado en casa, hospedaje, estética/grooming y veterinaria a domicilio con filtros por provincia/municipio, verificación escalonada (cédula + licencia/exequátur veterinario obligatorio para veterinarios) y panel `/admin/verificaciones`.
  - **Fase 2 (Adopciones):** Catálogo `/adopciones` con estado clínico transparente y solicitud de adopción estructurada.
  - **Fase 3 (Comunidad y Rescate):** Directorio de organizaciones (`/organizaciones`), Brigada de Levantamiento Vial (`/brigada-vial`), alertas de animales desaparecidos y rescate (`/alertas`, con ubicación y sin feed de comentarios) y guías educativas (`/cuidados`).
  - **Fase 4 (Donaciones):** `/donaciones-centros` con metas por municipio/centro veterinario gratuito y registro estructurado (cero ruido social o comentarios libres).
- **Pagos, certificados y perfil cliente:**
  - Al solicitar un servicio veterinario o de estética animal, el cliente realiza el **pago previo** junto con la solicitud (regla **9% / 91%**).
  - Carga privada de certificados/diplomas para proveedores.
  - Vista **`/mi-perfil`** para clientes con historial de citas y recomendaciones médicas.
- **Archivos SQL:** `schema.sql`, `seeds_rd.sql`, `migration_centros_regionales.sql`, `migration_desaparecidos.sql`, `migration_amorpeludo_mejoras.sql`.

### 4. TruequeRD (`truequerd/`)
Plataforma de economía circular, intercambio de bienes/talentos y servicios comunitarios geolocalizados en República Dominicana.
- **Tres vías simples (sin monedas internas ni puntos comunitarios):**
  1. **Trueque directo** de bienes o servicios entre usuarios (sin comisión).
  2. **Impulsos pagados** con tarjeta de crédito/débito para destacar perfiles o publicaciones.
  3. **Servicios y ventas con pago online seguro:** `9%` retenido por HappiCasaRD y `91%` para el proveedor/vendedor.
- **Funcionalidades principales:**
  - Verificación privada de identidad (KYC) y diplomas.
  - Selector de modalidad (*Solo Trueque*, *Solo Pago Online*, *Ambos*) con tarifas en `DOP` / `USD` (por hora o por servicio).
  - Botón **"Necesito"** junto a **"Ofrecer"** en el catálogo.
  - **Trueques mixtos** (artículo/servicio + dinero): pago previo obligatorio adjunto al solicitar y bloqueo de chat hasta existir monto pre-pagado sujeto a confirmación.
  - Generador de tarjeta Canvas `1080×1920` para Estados de WhatsApp, chat con zonas seguras RD, cierre de intercambio por **PIN/QR**, reputación e impulsor *"Disponible Hoy"*.
  - Soporte estructural para comercios B2B, banners hipersegmentados por provincia y envío interprovincial.
- **Archivos SQL y utilidades:** `schema.sql`, `seeds_rd.sql`, `migration_necesito.sql`, `migration_perfil_servicios.sql`, `migration_trueque_mixto_prepago.sql`, `migrate.php`, `verify_sql.php`.

### 5. Banco de Ideas RD (`banco-ideas/`)
Plataforma cívica y de innovación abierta para registrar, proteger y conectar ideas de proyectos en República Dominicana.
- **Propiedad intelectual y privacidad granular:**
  - Aviso legal obligatorio previo a publicar (deja claro que la plataforma registra sello de tiempo y autoría, pero no sustituye el registro legal ante **ONAPI**).
  - Huella digital inmutable **`SHA-256`** (`idea_hash`) + sello de tiempo (`hash_timestamp` / `created_at`).
  - Modo de visibilidad configurable (`resumen_publico` oculta solución propuesta y adjuntos privados hasta aprobar colaborador; `abierta_completa` muestra todo).
- **Colaboración estructurada sin ruido:**
  - 5 intenciones cerradas de colaboración con mensaje privado (contacto oculto hasta aprobación del creador).
  - Bitácora de evolución por hitos.
  - 6 categorías oficiales con subtemas y curaduría híbrida (apoyo comunitario + colaboraciones reales + sello editorial).
  - **Puente nativo con TruequeRD:** enlace directo **"Materializar en TruequeRD"** (`../truequerd/catalogo?q=...`).
- **Archivos SQL:** `schema.sql`, `seeds_rd.sql`.

### 6. RutasRD (`rutasrd/`)
Plataforma de **carpooling interurbano** seguro para compartir viajes entre provincias de República Dominicana.
- **Modelo financiero (9% dividido):**
  - `4.5%` tarifa de servicio al pasajero + `4.5%` comisión al conductor = **`9%` total** para HappiCasaRD.
  - `passenger_total_paid = base_subtotal + passenger_fee`
  - `driver_net_payout = base_subtotal - driver_fee`
- **Seguridad, KYC y privacidad:**
  - Verificación obligatoria en español (*Verificar Vehículo*: cédula, licencia, matrícula y foto real del vehículo) antes de publicar rutas (`verification_status = 'approved'`).
  - Placa (`plate_number`) y teléfono ocultos hasta que la reserva esté confirmada (`confirmed`).
  - Pago automático previo obligatorio antes de contactar/chatear al conductor.
  - **PIN de 4 dígitos** para confirmar abordaje.
- **Reglas operativas:**
  - Máximo **2 viajes por día por vehículo** y máximo **4 asientos** por viaje.
  - Categorías/filtros **Acepta niños** y **Acepta adultos mayores**.
  - Monedero interno (`carpool_wallets` / `carpool_wallet_tx`).
  - Reseñas mutuas con índice `UNIQUE (booking_id, reviewer_id)` en `carpool_reviews`.
- **10 Endpoints REST (`carpool`):**

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `POST` | `/api/carpool/vehicles` | Registrar vehículo y documentos KYC |
| `GET` | `/api/carpool/vehicles/me` | Consultar vehículos y estado de verificación del usuario |
| `POST` | `/api/carpool/trips` | Publicar un viaje interurbano |
| `GET` | `/api/carpool/trips` | Buscar/listar viajes disponibles con filtros |
| `GET` | `/api/carpool/trips/{id}` | Detalle de un viaje |
| `POST` | `/api/carpool/trips/{id}/book` | Reservar asientos (con pago previo y cálculo 4.5% + 4.5%) |
| `PATCH` | `/api/carpool/bookings/{id}/respond` | Aceptar o rechazar una solicitud de reserva |
| `POST` | `/api/carpool/bookings/{id}/verify-pin` | Verificar PIN de 4 dígitos al abordar |
| `PATCH` | `/api/carpool/trips/{id}/complete` | Finalizar viaje y liquidar monedero |
| `POST` | `/api/carpool/bookings/{id}/review` | Registrar reseña mutua post-viaje |

- **Archivos SQL:** `schema.sql`, `seeds_rd.sql`, `rutasrd_produccion.sql` (listo para cPanel/phpMyAdmin sin duplicados de clave primaria).

---

## Arquitectura y Estándar Técnico Compartido

- **Lenguaje:** PHP 8.2+ estricto (`declare(strict_types=1);` en todos los archivos).
- **Sin frameworks pesados:** MVC ligero propio en `app/Core/` (`Router`, `Controller`, `Model`, `Database`, `Request`, `Response`, `Session`, `Csrf`, `View`, `helpers`).
- **Base de Datos:** MariaDB / MySQL con PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`, motor InnoDB).
- **Geografía RD:** Tablas `provincias` (**32**) y `municipios` (**85+**) incluidas en los `seeds_rd.sql` de cada aplicación.
- **Autenticación:** WhatsApp OTP validado para códigos dominicanos (`809` / `829` / `849`).
- **Sesiones aisladas:** Cada módulo usa su propio nombre de cookie de sesión para convivir sin colisiones bajo un mismo dominio.
- **Multimedia y documentos privados:**
  - Imágenes públicas validadas por MIME real, redimensionadas y convertidas a `.webp` con **GD** en `storage/uploads/`.
  - Documentos sensibles (cédulas, licencias, matrículas, certificados, diplomas y PDFs privados) almacenados en `storage/private/` (bloqueado con `.htaccess` `Deny from all`) y servidos únicamente por controlador tras validar permisos.
- **PWA en los 6 proyectos:** `manifest.json`, `service-worker.js`, íconos oficiales (`assets/img/logo-happicasard.png`, `icons/icon-192.png`, `icons/icon-512.png`, `icons/apple-touch-icon.png`) y botón **"Instalar App"** en el footer.

---

## Estándares de Seguridad, UX e Higiene (Anti-AI Slop)

Todas las contribuciones deben cumplir estas reglas inquebrantables:

1. **Cero CSS inline:** Prohibido usar `style=""` o `<style>` en vistas PHP/HTML. Todo estilo vive en `public/assets/css/`.
2. **Cero JS inline:** Prohibido usar `onclick=""`, `onchange=""` o `<script>` embebidos en vistas. Todo comportamiento vive en módulos ES6 dentro de `public/assets/js/`.
3. **Separación MVC estricta:** Cero SQL en controladores/vistas y cero HTML en modelos/servicios.
4. **Seguridad:** Validación **CSRF** en todos los formularios/endpoints mutables (`Csrf`) y escape **XSS** obligatorio con `e()`.
5. **UTF-8 sin BOM:** Todos los archivos de código y `.sql` deben guardarse en UTF-8 sin BOM. En Windows/PowerShell, nunca pasar acentos inline a `mysql.exe -e`; importar siempre los `.sql` vía archivo o PDO.
6. **Cero emojis en la UI:** Usar exclusivamente iconos de **Material Symbols Rounded** (`<span class="material-symbols-rounded">...</span>`).
7. **Identidad visual unificada (Material Design 3):**
   - Tipografías: **`Plus Jakarta Sans`** (títulos) + **`DM Sans`** (cuerpo).
   - Superficies limpias `#FFFFFF` con borde `1.5px solid #E2DDD2` sobre lienzo cálido.
   - El **azul (`#0F4C81`)** está reservado exclusivamente para **CuidadoresRD**.
   - El **Hub (`happicasard`)** usa barra superior dorada (`#D4AF37`).

---

## Instalación y Arranque Local

### Requisitos
- **PHP 8.2+** con extensiones `pdo_mysql`, `gd`, `fileinfo`, `mbstring`.
- **MariaDB 10.4+** o **MySQL 8.0+**.
- **Apache** con `mod_rewrite` habilitado (XAMPP en Windows, MAMP/XAMPP/Valet en macOS).

### Clonación y Bases de Datos

1. Clonar el repositorio en la carpeta de proyectos de tu servidor local:
   ```bash
   git clone git@github.com:TU_USUARIO/happicasard-ecosystem.git happicasa
   ```
2. Crear las **5 bases de datos** con codificación `utf8mb4_unicode_ci`:
   - `care_db`
   - `amorpeludo_db`
   - `truequerd_db`
   - `banco_ideas_db`
   - `rutasrd_db`

### Importación de Esquemas y Migraciones SQL

Importar en cada base de datos sus archivos en orden:

1. **`care_db` (`cuidadoresrd/database/`):**
   - `schema.sql` → `seeds_rd.sql` → `migration_happikid_colores.sql` → `migration_nivel5_homenajes.sql` → `migration_cuidadores_mejoras.sql`
2. **`amorpeludo_db` (`amorpeludord/database/`):**
   - `schema.sql` → `seeds_rd.sql` → `migration_centros_regionales.sql` → `migration_desaparecidos.sql` → `migration_amorpeludo_mejoras.sql`
3. **`truequerd_db` (`truequerd/database/`):**
   - `schema.sql` → `seeds_rd.sql` → `migration_necesito.sql` → `migration_perfil_servicios.sql` → `migration_trueque_mixto_prepago.sql`
4. **`banco_ideas_db` (`banco-ideas/database/`):**
   - `schema.sql` → `seeds_rd.sql`
5. **`rutasrd_db` (`rutasrd/database/`):**
   - `schema.sql` → `seeds_rd.sql` *(o directamente `rutasrd_produccion.sql` en cPanel/phpMyAdmin para evitar duplicados de PK).*

### Configuración de Entorno (`config/.env`)

- `config/env.php` autodetecta `BASE_URL` automáticamente si `APP_URL` no está fijado.
- Si tu entorno local no usa `http://localhost/proyectos/happicasa/...` o requiere credenciales distintas, crea un archivo `config/.env` (ignorado por `.gitignore`) dentro de cada módulo con tus valores locales (`APP_URL`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, etc.).
- **Nunca** subas credenciales reales (`.env`, `config/env.local.php`) al repositorio.

---

## Despliegue en Producción (Linux / cPanel)

Reglas obligatorias para despliegue en HostGator / cPanel (`happicasard.com`):

1. **Ubicación de artefactos de deploy:** Todo archivo `.zip` y `.sql` generado para despliegue **debe guardarse dentro de `happicasa/deploy/`** (nunca suelto en la raíz ni fuera del proyecto). Esta carpeta está ignorada en Git salvo `.gitkeep`.
2. **Paquetes limpios:** Subir únicamente `.htaccess`, `app/`, `config/*.php`, `config/.env` (configurado en el servidor), `public/`, `storage/.htaccess` y `storage/uploads/`.
3. **Nunca subir a producción:** `.md`, `.sql`, `.log`, `.ps1`, `.cjs`, `.zip` ni `node_modules/`.
4. **Sensibilidad a mayúsculas/minúsculas:** Linux distingue mayúsculas y minúsculas en rutas y archivos (ej. `app/Controllers/...`, `banco-ideas`). Verificar siempre coincidencias exactas.
5. **Migración de dominio:** Al pasar de `mangoapp.co/*` a `happicasard.com/*`, actualizar `APP_URL` y las credenciales `DB_*` únicamente en el `config/.env` del servidor.

---

## Estado Actual y Pendientes

Los **6 módulos** están implementados, auditados y listos para su migración final a **`happicasard.com`**. Pendientes registrados:

1. **Color definitivo de `rutasrd`:** Por confirmar por la cliente para diferenciarlo aún más del borgoña de `banco-ideas`.
2. **Portada de *Homenajes de Vida (Nivel 6)* en `cuidadoresrd`:** A la espera de la fotografía oficial de la cliente (actualmente usa una portada generada `.webp`).
3. **Migración final de dominio:** Traslado desde `mangoapp.co/*` hacia `happicasard.com/*` al liberar el acceso al hosting/dominio definitivo.

---

## Documentación Interna y Guías

- [`AGENT.md`](./AGENT.md) — Reglas maestras para trabajar en el monorepo.
- [`CONTEXTO.md`](./CONTEXTO.md) — Fuente de verdad técnica y de negocio consolidada.
- Cada subproyecto (`cuidadoresrd/`, `amorpeludord/`, `truequerd/`, `banco-ideas/`, `rutasrd/`) incluye su propio `AGENT.md` local y su guía `.agent/skills/anti-ai-slop/SKILL.md` (cuando aplica) con los detalles específicos del módulo.
