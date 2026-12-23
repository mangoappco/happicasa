# CONTEXTO MAESTRO — Ecosistema HappiCasaRD

> Documento fuente de verdad para continuar el desarrollo entre **Windows (XAMPP)**, **macOS** y despliegue en **Linux/cPanel (HostGator / `happicasard.com`)**. Todo lo descrito aquí está verificado contra el código fuente real del repositorio.

---

## 1. Mapa del Ecosistema (Carpetas Reales, BDs, Sesiones y Paleta)

> **Nota sobre nombres de carpetas:** Borradores iniciales usaron `care`, `amorpeludo`, `BancoIdeas` y `aviajesrd`/`viajesrd`. Las carpetas canónicas reales en este monorepo (`happicasa/`) son: `cuidadoresrd`, `amorpeludord`, `banco-ideas` y `rutasrd`.

| Módulo | Carpeta | URL Local (XAMPP) | Ruta Staging (`mangoapp.co`) | Base de Datos Local | Sesión Aislada | Color Primario (`tokens.css`) | Contenedor / Superficie |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Hub Principal** | `happicasard/` | `http://localhost/proyectos/happicasa/happicasard/` | `https://mangoapp.co/happicasard/` | *(Estático HTML/CSS/JS)* | — | `#D4AF37` (Dorado identidad) | `#FBF3D5` / `#1C1917` |
| **CuidadoresRD** | `cuidadoresrd/` | `http://localhost/proyectos/happicasa/cuidadoresrd/public/` | `https://mangoapp.co/cuidadoresrd/` | `care_db` | `CARE_SESSID` | `#0F4C81` (Azul clínico) | `#DBEAFE` / `#F8F6F2` |
| **AmorPeludoRD** | `amorpeludord/` | `http://localhost/proyectos/happicasa/amorpeludord/public/` | `https://mangoapp.co/amorpeludord/` | `amorpeludo_db` | `AMORPELUDO_SESSION` | `#1B4332` (Verde bosque) | `#D8EDE2` / `#F8F5EE` |
| **TruequeRD** | `truequerd/` | `http://localhost/proyectos/happicasa/truequerd/public/` | `https://mangoapp.co/truequerd/` | `truequerd_db` | `TRUEQUERD_SESSION` | `#14532D` (Verde esmeralda) | `#CEE9D5` / `#FAF8F5` |
| **Banco de Ideas RD** | `banco-ideas/` | `http://localhost/proyectos/happicasa/banco-ideas/public/` | `https://mangoapp.co/bancoideasrd/` | `banco_ideas_db` | `BANCOIDEAS_SESSID` | `#881337` (Borgoña) | `#FFE4E6` / `#F8F6F2` |
| **RutasRD** | `rutasrd/` | `http://localhost/proyectos/happicasa/rutasrd/public/` | `https://mangoapp.co/rutasrd/` | `rutasrd_db` | `RUTASRD_SESSID` | `#C62828` (Carmesí)* | `#FEE2E2` / `#F3F4F6` |

*\*Nota sobre RutasRD:* La cliente evalúa definir un nuevo color definitivo para `rutasrd` para diferenciarlo aún más del borgoña de `banco-ideas`.

---

## 2. Estándar Técnico Obligatorio (Backend y Seguridad)

Las 5 aplicaciones web comparten la misma arquitectura limpia sin frameworks pesados:
- **Lenguaje:** PHP 8.2+ estricto (`declare(strict_types=1);` en todos los archivos).
- **Patrón MVC propio:** `app/Core/` (`Router.php`, `Controller.php`, `Model.php`, `Database.php`, `Request.php`, `Response.php`, `Session.php`, `Csrf.php`, `View.php`, `helpers.php`), `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Views/`.
- **Base de Datos:** MariaDB / MySQL con PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`, archivos `.sql` guardados en UTF-8 **sin BOM**).
- **Geografía RD:** Tablas `provincias` (32) y `municipios` (85+) incluidas en los `seeds_rd.sql` de cada módulo.
- **Seguridad:**
  - Protección CSRF en todos los formularios y endpoints mutables (`Csrf`).
  - Escape XSS obligatorio en vistas mediante `e()`.
  - Sesiones aisladas por aplicación (ver tabla superior) para evitar colisiones en el mismo dominio.
  - Autenticación por WhatsApp OTP dominicano (`809` / `829` / `849`).
- **Multimedia y Documentos Privados:**
  - Imágenes públicas convertidas a `.webp` vía `GD` en `storage/uploads/`.
  - Documentos sensibles (cédulas, licencias, matrículas, certificados/diplomas, PDFs privados) almacenados fuera de acceso directo en `storage/private/` (protegido con `.htaccess` `Deny from all`) y servidos únicamente tras validar permisos en controlador.
- **PWA en los 6 proyectos:** `manifest.json`, `service-worker.js`, íconos con el logo oficial de HappiCasaRD (`assets/img/logo-happicasard.png`, `icons/icon-192.png`, `icons/icon-512.png`, `icons/apple-touch-icon.png`) y botón **"Instalar App"** en el footer.

---

## 3. Reglas de UX e Higiene Radical (Anti-AI Slop)

Cada subcarpeta cuenta con su `AGENT.md` y/o `.agent/skills/anti-ai-slop/SKILL.md`. Las reglas transversales son inquebrantables:
1. **Cero CSS inline:** Prohibido usar `style=""` o bloques `<style>` en vistas PHP/HTML. Todo estilo vive en `public/assets/css/` (`tokens.css`, `reset.css`, `layout.css`, `components.css`, `compat-m3.css` y `pages/`).
2. **Cero JS inline:** Prohibido usar `onclick=""` o `<script>` embebidos en vistas. Todo comportamiento vive en módulos ES6 dentro de `public/assets/js/`.
3. **Cero emojis en la UI:** Usar exclusivamente iconos de **Material Symbols Rounded** (`<span class="material-symbols-rounded">...</span>`).
4. **Identidad Visual Unificada (Material Design 3):**
   - Tipografías: `Plus Jakarta Sans` (títulos) + `DM Sans` (cuerpo).
   - Superficies limpias (`#FFFFFF` con borde `1.5px solid #E2DDD2`) sobre lienzo cálido.
   - El **azul** (`#0F4C81`) queda reservado exclusivamente para **CuidadoresRD**.
   - El **Hub (`happicasard`)** usa barra superior dorada (`#D4AF37`), muestra únicamente las **5 plataformas** en la barra superior (sin saturar con otros enlaces) y mantiene la sección **Lo que comparten las cinco plataformas** (incluyendo *Transparencia sin cargos ocultos*) en la parte inferior (`#pilares`).

---

## 4. Reglas de Negocio Críticas por Módulo

### A. `happicasard/` (Hub Principal)
- Portada con descripción unificada del ecosistema, carrusel visual con slides `.webp` de las 5 plataformas, tarjetas descriptivas de cada vertical, sección inferior `#pilares` y barra inferior móvil + botón PWA.

### B. `cuidadoresrd/` (CuidadoresRD)
- **Liquidación:** 9% comisión de plataforma / 91% para el proveedor sobre el paquete contratado.
- **Niveles y Homenajes:** Nivel 5 (*Legado y Homenaje / Conmemoraciones*) configurado con `visibleOnMain = false` (acceso interno). Bloque separado para **Homenajes de Vida (Nivel 6)** con portada dedicada (`homenajes_nivel6.webp`).
- **Certificados y Cumplimiento:** Carga privada de certificados/diplomas en perfil del proveedor; cláusula obligatoria anti-acuerdos/pagos fuera de la plataforma al crear perfil.
- **Chat y Perfil Cliente:** Chat bloqueado hasta que la reserva esté pagada o pre-pagada; vista `/mi-perfil` para que el cliente consulte su historial de citas y reportes recibidos.
- **Migraciones SQL clave:** `schema.sql`, `seeds_rd.sql`, `migration_happikid_colores.sql`, `migration_nivel5_homenajes.sql`, `migration_cuidadores_mejoras.sql`.

### C. `amorpeludord/` (AmorPeludoRD)
- **Pagos en Solicitudes:** Al solicitar un servicio veterinario o de estética animal, el cliente realiza el pago previo junto con la solicitud (regla 9% / 91%).
- **Certificados y Perfil Cliente:** Carga privada de certificados/diplomas para proveedores veterinarios y estética; vista `/mi-perfil` para clientes con historial de citas y recomendaciones médicas.
- **Alertas de Desaparecidos:** Módulo de reportes/alertas para reportar animales desaparecidos con ubicación (sin feed de comentarios).
- **Migraciones SQL clave:** `schema.sql`, `seeds_rd.sql`, `migration_centros_regionales.sql`, `migration_desaparecidos.sql`, `migration_amorpeludo_mejoras.sql`.

### D. `truequerd/` (TruequeRD)
- **Tres Vías Simples (Sin Coins/Puntos):** Se eliminaron las menciones a monedas internas o puntos comunitarios:
  1. Trueque directo de bienes o servicios entre usuarios (sin comisión).
  2. Impulsos pagados con tarjeta de crédito/débito para destacar perfiles o publicaciones.
  3. Servicios y ventas con pago online seguro: 9% retenido por HappiCasaRD y 91% para el proveedor/vendedor.
- **Perfil, Modalidad y Necesidades:** Verificación privada de identidad y diplomas; selector de modalidad (*Solo Trueque*, *Solo Pago Online*, *Ambos*) con tarifas `DOP`/`USD` (por hora o por servicio); botón **"Necesito"** junto a **"Ofrecer"** en catálogo.
- **Trueques Mixtos:** Pago previo obligatorio adjunto al solicitar un trueque mixto (artículo/servicio + dinero) y bloqueo de chat hasta existir monto pre-pagado sujeto a confirmación.
- **Migraciones SQL clave:** `schema.sql`, `seeds_rd.sql`, `migration_necesito.sql`, `migration_perfil_servicios.sql`, `migration_trueque_mixto_prepago.sql`.

### E. `banco-ideas/` (Banco de Ideas RD)
- **Propiedad Intelectual y Privacidad:** Aviso legal obligatorio previo a publicar (no sustituye registro en ONAPI); huella digital inmutable `SHA-256` + sello de tiempo (`created_at`); visibilidad granular por campo (`visibility_mode`: Resumen Público vs. Abierta Completa).
- **Colaboración sin Ruido:** 5 intenciones cerradas de colaboración + mensaje privado (contacto oculto hasta aprobación del creador), bitácora de evolución por hitos, 6 categorías oficiales con subtemas y puente directo **"Materializar en TruequeRD"** (`/truequerd/catalogo?q=...`).
- **SQL:** `schema.sql`, `seeds_rd.sql`.

### F. `rutasrd/` (RutasRD — Carpooling Interurbano)
- **Modelo Financiero (9% dividido):** 4.5% tarifa de servicio al pasajero + 4.5% comisión al conductor = 9% total para HappiCasaRD.
- **Seguridad, KYC y Privacidad:** Verificación obligatoria en español (*Verificar Vehículo*: cédula, licencia, matrícula, foto real del vehículo; estados en español). Placa y teléfono ocultos hasta reserva confirmada (`confirmed`). Pago automático previo obligatorio antes de contactar/chatear al chofer.
- **Reglas Operativas:** Límite máximo de 2 viajes/día por vehículo y máximo 4 asientos; categorías/filtros **Acepta niños** y **Acepta adultos mayores**; monedero (`carpool_wallets` / `carpool_wallet_tx`); reseña mutua con índice `UNIQUE (booking_id, reviewer_id)` en `carpool_reviews`.
- **10 Endpoints REST:** `POST /api/carpool/vehicles`, `GET /api/carpool/vehicles/me`, `POST /api/carpool/trips`, `GET /api/carpool/trips`, `GET /api/carpool/trips/{id}`, `POST /api/carpool/trips/{id}/book`, `PATCH /api/carpool/bookings/{id}/respond`, `POST /api/carpool/bookings/{id}/verify-pin`, `PATCH /api/carpool/trips/{id}/complete`, `POST /api/carpool/bookings/{id}/review`.
- **SQL:** `schema.sql`, `seeds_rd.sql`, `rutasrd_produccion.sql` (listo para cPanel/phpMyAdmin sin duplicados de PK).

---

## 5. Estado Actual, Pendientes y Guía de Deploy (HostGator / `happicasard.com`)

- **Estado actual:** Todos los módulos están implementados, auditados en navegador y listos para migración al dominio final **`happicasard.com`**.
- **Pendientes conocidos:**
  1. Confirmar el nuevo color definitivo de `rutasrd` cuando la cliente lo elija.
  2. Recibir la fotografía oficial de la cliente para la portada de *Homenajes de Vida (Nivel 6)* en `cuidadoresrd` (actualmente usa portada generada `.webp`).
  3. Ejecutar la migración final desde `mangoapp.co/*` hacia `happicasard.com/*` cuando se libere el acceso al dominio/hosting.
- **Reglas de Deploy en Linux/cPanel:**
  - **Ubicación obligatoria de artefactos de deploy:** Todo archivo `.zip` y `.sql` generado para despliegue **debe guardarse dentro de `happicasa/deploy/`** (nunca suelto en `proyectos/` ni en la raíz de `happicasa/`). Esta carpeta está ignorada en Git salvo `.gitkeep`.
  - Usar siempre paquetes limpios (solo `.htaccess`, `app/`, `config/*.php`, `config/.env`, `public/`, `storage/.htaccess` y `storage/uploads/`). **Nunca subir** `.md`, `.sql`, `.log`, `.ps1`, `.cjs`, `.zip` ni `node_modules/`.
  - **Sensibilidad a mayúsculas/minúsculas:** Linux distingue mayúsculas y minúsculas en rutas y archivos (`App/Controllers/...`, `banco-ideas`). Verificar siempre coincidencias exactas al mover archivos desde Windows/macOS.
  - **Rutas relativas:** `config/env.php` autodetecta `BASE_URL` si `APP_URL` no está fijado; al migrar a `happicasard.com`, actualizar `APP_URL` y credenciales `DB_*` únicamente en el `config/.env` del servidor (nunca en Git).

---

## 6. Arranque Rápido en macOS

1. Clonar el repositorio privado en la carpeta de proyectos de tu servidor local (MAMP / XAMPP / Laragon / Valet):
   ```bash
   git clone git@github.com:TU_USUARIO/happicasard-ecosystem.git happicasa
   ```
2. Crear las 5 bases de datos en MySQL/MariaDB (`utf8mb4_unicode_ci`):
   - `care_db`, `amorpeludo_db`, `truequerd_db`, `banco_ideas_db`, `rutasrd_db`.
3. Importar en cada base de datos su `database/schema.sql`, `database/seeds_rd.sql` y sus archivos `database/migration_*.sql` en orden cronológico (o `rutasrd/database/rutasrd_produccion.sql` para `rutasrd_db`).
4. Si en macOS la URL local no es `http://localhost/proyectos/happicasa/...`, configurar `APP_URL` y `DB_*` en un archivo `config/.env` local dentro de cada módulo (ignorado por `.gitignore`).
5. Abrir la carpeta raíz `happicasa/` en **Antigravity** e indicar: *"Lee `AGENT.md` y `CONTEXTO.md` de la raíz; continuamos con el ecosistema HappiCasaRD."*
