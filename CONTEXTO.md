# CONTEXTO MAESTRO — Ecosistema HappiCasaRD

> **Biblia técnica y funcional del ecosistema HappiCasaRD.** Todo lo documentado aquí está verificado directamente contra el código fuente real de los 6 proyectos dentro de `happicasa/` para trabajar sin pérdida de contexto entre **Windows (XAMPP)**, **macOS** y **Linux/cPanel (`mangoapp.co` / `happicasard.com`)**.

---

## 1. Mapa del Ecosistema (Carpetas, URLs, BDs, Sesiones y Paleta)

> **Nota histórica de nombres:** Borradores iniciales usaron `care`, `amorpeludo`, `BancoIdeas` y `aviajesrd`/`viajesrd`. Las carpetas canónicas reales en este monorepo son: `happicasard`, `cuidadoresrd`, `amorpeludord`, `truequerd`, `banco-ideas` y `rutasrd`.

| Módulo | Carpeta | URL Local (XAMPP) | Ruta Staging (`mangoapp.co`) | Destino Final (`happicasard.com`) | BD Local | Sesión Aislada | Color Primario (`tokens.css`) | Contenedor / Superficie |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Hub Principal** | `happicasard/` | `http://localhost/proyectos/happicasa/happicasard/` | `https://mangoapp.co/happicasard/` | `https://happicasard.com/` | *(Estático)* | — | `#D4AF37` (Dorado identidad) | `#FBF3D5` / `#1C1917` |
| **CuidadoresRD** | `cuidadoresrd/` | `http://localhost/proyectos/happicasa/cuidadoresrd/public/` | `https://mangoapp.co/cuidadoresrd/` | `https://happicasard.com/cuidadoresrd/` | `care_db` | `CARE_SESSID` | `#0F4C81` (Azul clínico) | `#DBEAFE` / `#F8F6F2` |
| **AmorPeludoRD** | `amorpeludord/` | `http://localhost/proyectos/happicasa/amorpeludord/public/` | `https://mangoapp.co/amorpeludord/` | `https://happicasard.com/amorpeludord/` | `amorpeludo_db` | `AMORPELUDO_SESSION` | `#1B4332` (Verde bosque) | `#D8EDE2` / `#F8F5EE` |
| **TruequeRD** | `truequerd/` | `http://localhost/proyectos/happicasa/truequerd/public/` | `https://mangoapp.co/truequerd/` | `https://happicasard.com/truequerd/` | `truequerd_db` | `TRUEQUERD_SESSION` | `#14532D` (Verde esmeralda) | `#CEE9D5` / `#FAF8F5` |
| **Banco de Ideas RD** | `banco-ideas/` | `http://localhost/proyectos/happicasa/banco-ideas/public/` | `https://mangoapp.co/bancoideasrd/` | `https://happicasard.com/bancoideasrd/` | `banco_ideas_db` | `BANCOIDEAS_SESSID` | `#881337` (Borgoña) | `#FFE4E6` / `#F8F6F2` |
| **RutasRD** | `rutasrd/` | `http://localhost/proyectos/happicasa/rutasrd/public/` | `https://mangoapp.co/rutasrd/` | `https://happicasard.com/rutasrd/` | `rutasrd_db` | `RUTASRD_SESSID` | `#C62828` (Carmesí)* | `#FEE2E2` / `#F3F4F6` |

*\*Nota sobre RutasRD:* La cliente evalúa definir un nuevo color definitivo para `rutasrd` para diferenciarlo aún más del borgoña de `banco-ideas`.

---

## 2. Estándar Técnico Obligatorio (Backend, Seguridad y PWA)

Las 5 aplicaciones web comparten la misma arquitectura limpia sin frameworks pesados:
- **Lenguaje:** PHP 8.2+ estricto (`declare(strict_types=1);` en todos los archivos).
- **Patrón MVC propio:** `app/Core/` (`Autoloader.php`, `Controller.php`, `Csrf.php`, `Database.php`, `Model.php`, `Request.php`, `Response.php`, `Router.php`, `Session.php`, `View.php`, `helpers.php`), `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Views/`.
- **Base de Datos:** MariaDB / MySQL con PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`, archivos `.sql` guardados en UTF-8 **sin BOM**).
- **Geografía RD:** Tablas `provincias` (32) y `municipios` (85+) incluidas en los `seeds_rd.sql` de cada módulo, con endpoint `api/municipios/{id}` para selects dependientes.
- **Seguridad:**
  - Protección CSRF en todos los formularios y endpoints mutables (`Csrf`).
  - Escape XSS obligatorio en vistas mediante `e()`.
  - Sesiones aisladas por aplicación (ver tabla superior) para evitar colisiones en el mismo dominio.
  - Autenticación por **WhatsApp OTP dominicano** (`809` / `829` / `849`) vía `WhatsAppService.php`: soporta `WHATSAPP_DRIVER=sandbox` (desarrollo local), `Evolution API` y `WhatsApp Cloud API`.
- **Multimedia y Documentos Privados:**
  - Imágenes públicas convertidas a `.webp` vía `GD` (`ImageUploader.php`) en `storage/uploads/`.
  - Documentos sensibles (cédulas, licencias, matrículas, certificados/diplomas, adjuntos privados) almacenados fuera de acceso directo en `storage/private/` (protegido con `.htaccess` `Deny from all`) vía `PrivateDocumentUploader.php` / `AttachmentUploader.php`, servidos únicamente tras validar permisos en controlador.
- **PWA en los 6 proyectos:**
  - `manifest.json` + `service-worker.js` + íconos con el logo oficial de HappiCasaRD (`logo-happicasard.png`, `icons/icon-192.png`, `icons/icon-512.png`, `icons/apple-touch-icon.png`).
  - Botón **"Instalar App"** en el footer (`pwa-install.js`) con fallback de instrucciones para navegadores sin `beforeinstallprompt` (iOS/Safari).

---

## 3. Reglas de UX e Higiene Radical (Anti-AI Slop)

Cada subcarpeta cuenta con su `AGENT.md` (y `truequerd/.agent/skills/anti-ai-slop/SKILL.md`). Reglas transversales inquebrantables:
1. **Cero CSS inline:** Prohibido usar `style=""` o bloques `<style>` en vistas PHP/HTML. Todo vive en `public/assets/css/` (`tokens.css`, `reset.css`, `layout.css`, `components.css`, `compat-m3.css`, `pages/`).
2. **Cero JS inline:** Prohibido usar `onclick=""` o `<script>` embebidos en vistas. Todo vive en módulos ES6 dentro de `public/assets/js/` (`api.js`, `app.js`, `modules/`).
3. **Cero emojis en la UI:** Usar exclusivamente iconos de **Material Symbols Rounded** (`<span class="material-symbols-rounded">...</span>`).
4. **Identidad Visual Unificada (Material Design 3):**
   - Tipografías: `Plus Jakarta Sans` (títulos) + `DM Sans` (cuerpo).
   - Superficies limpias (`#FFFFFF` con borde `1.5px solid #E2DDD2`) sobre lienzo cálido.
   - El **azul** (`#0F4C81`) queda reservado exclusivamente para **CuidadoresRD**.
   - El **Hub (`happicasard`)** usa barra superior dorada (`#D4AF37`), muestra únicamente las **5 plataformas** en la barra superior (`CuidadoresRD`, `AmorPeludoRD`, `TruequeRD`, `Banco de Ideas RD`, `RutasRD`) y mantiene la sección **Lo que comparten las cinco plataformas** (incluyendo *Transparencia sin cargos ocultos*) en la parte inferior (`#pilares`).

---

## 4. Arquitectura Detallada por Módulo (Rutas, Tablas, Reglas y Cuentas Demo)

### A. `happicasard/` (Hub Principal)
- **Archivos clave:** `index.html`, `assets/css/tokens.css`, `assets/css/hub.css`, `assets/js/hub.js`, `manifest.json`, `service-worker.js`, `assets/img/logo-happicasard.png`, `assets/img/slides/slide-{cuidadores,amorpeludo,trueque,ideas,rutas}.webp`.
- **Funcionalidad:** Portada con descripción unificada del ecosistema, carrusel visual de las 5 plataformas, tarjetas de acceso a los 5 módulos (actualmente apuntando a `https://mangoapp.co/<ruta>/`; actualizar a `https://happicasard.com/<ruta>/` en la migración final), sección `#pilares`, footer con botón PWA y barra inferior móvil.

### B. `cuidadoresrd/` (CuidadoresRD)
- **Controladores:** `HomeController`, `ProviderController`, `ClientController`, `LegacyController`, `AdminController`, `AuthController`, `MediaController`.
- **Servicios:** `SettlementService.php` (9% / 91%), `PrivateDocumentUploader.php`, `ImageUploader.php`, `WhatsAppService.php`.
- **Tablas BD (`care_db`):** `provincias`, `municipios`, `usuarios`, `usuarios_otp`, `service_packages`, `proveedores_perfil`, `proveedores_paquetes`, `solicitudes_servicio`, `homenajes_muro`, `homenajes_evaluaciones`, `homenajes_insumos`, `homenajes_disenos`, `homenajes_aniversarios` (+ columnas de mejoras).
- **Migraciones SQL en orden:** `schema.sql` → `seeds_rd.sql` → `migration_happikid_colores.sql` → `migration_nivel5_homenajes.sql` → `migration_cuidadores_mejoras.sql`.
- **Rutas principales:** `/`, `/catalogo`, `/solicitar`, `/proveedores`, `/proveedor/{slug}`, `/registro-profesional`, `/mi-perfil`, `/panel-proveedor`, `/solicitud/{id}/decision`, `/solicitud/{id}/reporte`, `/solicitud/{id}/chat`, `/homenajes-de-vida` (`/disenar`, `/conmemoraciones`, `/aniversarios`, `/muro`, `/evaluar`), `/admin` (verificaciones, solicitudes, confirmar pago, certificados, evaluaciones, homenajes).
- **Reglas de negocio críticas:**
  - Liquidación **9% plataforma / 91% proveedor** sobre el paquete.
  - **Nivel 5** (*Legado y Homenaje / Conmemoraciones*) con `visibleOnMain = false` (acceso interno). Bloque separado para **Homenajes de Vida (Nivel 6)** con portada dedicada (`homenajes_nivel6.webp`, pendiente de foto oficial de la cliente).
  - Carga privada de certificados/diplomas en perfil del proveedor + cláusula obligatoria anti-acuerdos/pagos fuera de la plataforma al crear perfil.
  - Chat bloqueado hasta confirmar pago o pre-pago; `/mi-perfil` muestra historial de citas y reportes al cliente.
- **Cuentas demo (`seeds_rd.sql`):** Admin `+18095550000`, Proveedores `+18095551001`, `+18295551002`, `+18495551003`, `+18095551004`.

### C. `amorpeludord/` (AmorPeludoRD)
- **Controladores:** `ProviderController`, `ServiceRequestController`, `AdoptionController`, `CommunityController`, `DonationController`, `AdminController`, `AuthController`, `MediaController`.
- **Tablas BD (`amorpeludo_db`):** `provincias`, `municipios`, `usuarios`, `usuarios_otp`, `categorias_servicios`, `proveedores_perfil`, `proveedores_servicios`, `adopciones_publicaciones`, `adopciones_solicitudes`, `organizaciones`, `brigada_vial_reportes`, `alertas_rescate`, `guias_cuidados`, `centros_veterinarios_metas`, `donaciones_centros`.
- **Migraciones SQL en orden:** `schema.sql` → `seeds_rd.sql` → `migration_centros_regionales.sql` → `migration_desaparecidos.sql` → `migration_amorpeludo_mejoras.sql`.
- **Rutas principales:** `/`, `/catalogo`, `/proveedores`, `/proveedor/{slug}`, `/soy-proveedor`, `/solicitar-servicio/{slug}`, `/mi-perfil`, `/panel-proveedor`, `/servicio/{id}/decision`, `/servicio/{id}/reporte`, `/adopciones` (`/publicar`, `/mis-solicitudes`, `/adopcion/{slug}`), `/organizaciones`, `/brigada-vial`, `/alertas` (incluye desaparecidos con ubicación, sin feed de comentarios), `/cuidados`, `/donaciones-centros`, `/admin`.
- **Reglas de negocio críticas:**
  - Pago anticipado obligatorio adjunto al enviar la solicitud de servicio veterinario o de estética (regla 9% / 91%).
  - Carga privada de certificados/diplomas para veterinarios y especialistas en estética animal.
  - Perfil del cliente (`/mi-perfil`) con cantidad de citas y reportes/recomendaciones veterinarias.
- **Cuentas demo (`seeds_rd.sql`):** Admin `+18095550000`, Proveedores `+18095551100`, `+18295552200`, `+18095553300`, `+18295554400`, `+18495555500`.

### D. `truequerd/` (TruequeRD)
- **Controladores:** `CatalogController`, `PublicationController`, `BarterController`, `ProfileController`, `B2BController`, `WalletController`, `AdminController`, `AuthController`, `MediaController`.
- **Tablas BD (`truequerd_db`):** `provincias`, `municipios`, `zonas_seguras`, `categorias`, `usuarios`, `usuarios_otp`, `talentos_usuario`, `publicaciones`, `propuestas_trueque`, `propuestas_items`, `chat_mensajes`, `calificaciones_reputacion`, `solicitudes_destacados`, `banners_publicidad`, `envios_interprovinciales`, `wallets`, `ledger_trukes`, `notificaciones`.
- **Migraciones SQL en orden:** `schema.sql` → `seeds_rd.sql` → `migration_necesito.sql` → `migration_perfil_servicios.sql` → `migration_trueque_mixto_prepago.sql`.
- **Rutas principales:** `/`, `/catalogo`, `/necesidades` (botón **Necesito** junto a **Ofrecer**), `/donaciones`, `/voluntariado`, `/publicacion/{slug}`, `/comercios`, `/comercio/{slug}`, `/publicar`, `/mis-publicaciones`, `/publicacion/destacar/{id}`, `/trueque/proponer/{id}`, `/mis-trueques`, `/trueque/chat/{id}`, `/api/chat/{id}/mensajes`, `/api/chat/{id}/enviar`, `/perfil` (`/editar`, `/kyc`), `/miembro/{id}`, `/servicio/contratar/{id}`, `/servicio/completar/{id}`, `/admin` (`kyc`, `comercios`, `destacados`, `banners`, `moderacion`).
- **Reglas de negocio críticas:**
  - **Sin Coins/Puntos en UI:** Se eliminó toda mención a monedas internas. Solo 3 vías simples: (1) Trueque directo sin comisión, (2) Impulsos pagados con tarjeta, (3) Servicios/ventas con pago online seguro (**9% HappiCasaRD / 91% proveedor**).
  - Perfil con verificación privada de identidad y diplomas (botones de archivo en español) + selector de modalidad (*Solo Trueque*, *Solo Pago Online*, *Ambos*) con tarifa por hora o servicio (`DOP`/`USD`).
  - **Trueques mixtos:** Pago previo obligatorio adjunto al solicitar un trueque mixto + bloqueo de chat hasta que exista monto pre-pagado sujeto a confirmación.
- **Cuentas demo (`seeds_rd.sql`):** Admin `+18095550000` (OTP de prueba en sandbox: `123456`).

### E. `banco-ideas/` (Banco de Ideas RD)
- **Controladores:** `IdeaController`, `ProfileController`, `AdminController`, `AuthController`, `MediaController`.
- **Servicios:** `IdeaHashService.php` (huella `SHA-256`), `AttachmentUploader.php` (PDFs privados), `ImageUploader.php` (`.webp`), `WhatsAppService.php`.
- **Tablas BD (`banco_ideas_db`):** `provincias`, `municipios`, `usuarios`, `usuarios_otp`, `categorias_ideas`, `subcategorias_ideas`, `ideas`, `idea_adjuntos`, `idea_votos`, `idea_colaboraciones`, `idea_bitacora`, `idea_denuncias`, y tablas base Fase 2 (`convocatorias_innovacion`, `espacios_patrocinados`, `salas_inversionistas`).
- **SQL en orden:** `schema.sql` → `seeds_rd.sql`.
- **Rutas principales:** `/`, `/ideas`, `/publicar-idea`, `/idea/{slug}` (`/votar`, `/colaborar`, `/bitacora`, `/etapa`, `/imagen`, `/denunciar`), `/perfil`, `/miembro/{id}`, `/admin` (destacar, moderar, cambiar categoría, usuarios, denuncias).
- **Reglas de negocio críticas:**
  - Aviso legal obligatorio previo a publicar (no sustituye registro en ONAPI).
  - Huella digital inmutable `SHA-256` + sello de tiempo (`created_at`).
  - Privacidad granular por campo (`visibility_mode`: Resumen Público vs. Abierta Completa).
  - 5 intenciones cerradas de colaboración + mensaje privado (contacto oculto hasta aprobación del creador), bitácora de evolución por hitos, 6 categorías oficiales y puente directo **"Materializar en TruequeRD"** (`/truequerd/catalogo?q=...`).
- **Cuentas demo (`seeds_rd.sql`):** Admin `+18095550000`, Miembros `+18095552001`, `+18095552002`, `+18095552003`.

### F. `rutasrd/` (RutasRD — Carpooling Interurbano)
- **Controladores:** `TripController`, `VehicleController`, `BookingController`, `ApiCarpoolController`, `AdminController`, `AuthController`, `MediaController`.
- **Servicios:** `CarpoolFinanceService.php`, `CarpoolService.php`, `ImageUploader.php`, `WhatsAppService.php`.
- **Tablas BD (`rutasrd_db`):** `provincias`, `municipios`, `usuarios`, `usuarios_otp`, `carpool_vehicles`, `carpool_trips`, `carpool_bookings`, `carpool_reviews` (con `UNIQUE (booking_id, reviewer_id)`), `carpool_messages`, `carpool_wallets`, `carpool_wallet_tx`.
- **SQL:** `schema.sql` + `seeds_rd.sql` (local) o `rutasrd_produccion.sql` (cPanel/phpMyAdmin seguro sin PK duplicadas).
- **Rutas Web:** `/`, `/viajes`, `/viaje/{id}`, `/mi-vehiculo`, `/publicar-viaje`, `/viaje/{id}/completar`, `/mis-viajes`, `/viaje/{id}/reservar`, `/reservas/{id}/{responder,verificar-pin,cancelar,resena}`, `/viajes/chat/{id}`, `/monedero` (`/recargar`), `/admin`, `/admin/vehiculos/{id}/revisar`.
- **10 Endpoints REST:**
  - `POST /api/carpool/vehicles` | `GET /api/carpool/vehicles/me`
  - `POST /api/carpool/trips` | `GET /api/carpool/trips` | `GET /api/carpool/trips/{id}`
  - `POST /api/carpool/trips/{id}/book` | `PATCH /api/carpool/bookings/{id}/respond`
  - `POST /api/carpool/bookings/{id}/verify-pin` | `PATCH /api/carpool/trips/{id}/complete` | `POST /api/carpool/bookings/{id}/review`
- **Reglas de negocio críticas:**
  - Comisión **4.5% pasajero + 4.5% conductor = 9% total** para HappiCasaRD.
  - Verificación obligatoria en español (*Verificar Vehículo*: cédula, licencia, matrícula, foto real del vehículo; estados en español).
  - Placa y teléfono ocultos hasta reserva confirmada (`confirmed`); **pago automático previo obligatorio antes de contactar/chatear al chofer**.
  - Menú superior visible aunque no esté logueado (solicita login al abrir rutas protegidas); categorías/filtros **Acepta niños** y **Acepta adultos mayores**; límite 2 viajes/día por vehículo y máx. 4 asientos; monedero + PIN de abordaje de 4 dígitos.
- **Cuentas demo (`seeds_rd.sql`):** Admin `+18095550000`, Conductores/Miembros `+18095553001` al `+18095553005`.

---

## 5. Estado Actual, Pendientes y Protocolo de Deploy (HostGator / cPanel)

- **Estado actual:** Todos los módulos están implementados, auditados en navegador y listos para migración al dominio final **`happicasard.com`**.
- **Pendientes conocidos:**
  1. Confirmar el nuevo color definitivo de `rutasrd` cuando la cliente lo elija.
  2. Recibir la fotografía oficial de la cliente para la portada de *Homenajes de Vida (Nivel 6)* en `cuidadoresrd` (actualmente usa `homenajes_nivel6.webp`).
  3. Ejecutar la migración final desde `mangoapp.co/*` hacia `happicasard.com/*` cuando se libere el acceso al dominio/hosting (y actualizar enlaces del Hub `happicasard/index.html`).
- **Reglas estrictas de Deploy (Linux / cPanel):**
  - **Ubicación obligatoria de artefactos de deploy:** Todo `.zip` y `.sql` generado para despliegue **debe guardarse dentro de `happicasa/deploy/`** (nunca suelto en `proyectos/` ni en la raíz de `happicasa/`). Ignorado en Git salvo `.gitkeep`.
  - **Whitelist de empaquetado:** Incluir únicamente `.htaccess`, `app/`, `config/*.php`, `config/.env`, `public/`, `storage/.htaccess`, `storage/logs/.htaccess`, `storage/private/.htaccess` y `storage/uploads/` (en Hub `happicasard`: `index.html`, `.htaccess`, `manifest.json`, `service-worker.js`, `assets/`, `icons/`). **Nunca incluir** `.md`, `.sql`, `.log`, `.ps1`, `.cjs`, `.zip` ni `node_modules/`.
  - **Rutas ZIP con `/` (POSIX):** Generar siempre los `.zip` con barras `/` para evitar errores de `Permission denied` o carpetas mal extraídas al descomprimir en cPanel/Linux.
  - **Plantilla `config/.env` de producción (nunca subir claves reales a Git):**
    ```env
    APP_ENV=production
    APP_DEBUG=false
    APP_SECRET=<salt_unico_por_modulo>
    DB_HOST=localhost
    DB_PORT=3306
    DB_NAME=<bd_cpanel>
    DB_USER=<usuario_cpanel>
    DB_PASS=<password_cpanel>
    WHATSAPP_DRIVER=sandbox
    ```
  - **Sensibilidad a mayúsculas/minúsculas y `BASE_URL`:** Linux distingue mayúsculas/minúsculas en rutas y clases (`App/Controllers/...`). `config/env.php` autodetecta `BASE_URL` dinámicamente si `APP_URL` no está fijado.

---

## 6. Arranque Rápido en macOS

1. Clonar el repositorio privado en tu carpeta de servidor local (MAMP / XAMPP / Laragon / Valet):
   ```bash
   git clone git@github.com:mangoappco/happicasa.git
   ```
2. Crear las 5 bases de datos en MySQL/MariaDB (`utf8mb4_unicode_ci`):
   - `care_db`, `amorpeludo_db`, `truequerd_db`, `banco_ideas_db`, `rutasrd_db`.
3. Importar en cada base de datos su `database/schema.sql`, `database/seeds_rd.sql` y sus archivos `database/migration_*.sql` en orden cronológico (ver Sección 4).
4. Si en macOS la URL local no coincide con `http://localhost/proyectos/happicasa/...` o cambia el usuario/clave de MySQL, crear un `config/.env` local dentro de cada módulo (ignorado por `.gitignore`).
5. Abrir `happicasa/` en **Antigravity** e indicar: *"Lee `AGENT.md` y `CONTEXTO.md` de la raíz; continuamos con el ecosistema HappiCasaRD."*

---

## 7. Metodología de Guías de Revisión en PDF y Comunicación con la Cliente

Cuando se solicite una **guía de revisión** o **resumen para la cliente** (Winifer María Minaya):

1. **Lenguaje y tono obligatorio:**
   - **0 tecnicismos:** No mencionar PHP, SQL, JSON, CSS, hashes, endpoints, tablas ni rutas internas de servidor. Explicar todo en lenguaje claro de negocio y experiencia de usuario.
   - **Primera persona singular:** Redactar siempre en primera persona (*"yo"*, *"implementé"*, *"ajusté"*), **nunca** en plural (*"nosotros"* / *"nos"*).
2. **Metodología técnica de generación del PDF:**
   - **Capturas reales con Playwright:** Levantar navegador headless (Chromium), iniciar sesión con OTP de prueba (`+18095550000` / cuentas demo) cuando aplique y tomar capturas limpias (`1280×800` o móvil según corresponda) de cada pantalla nueva o modificada.
   - **Maquetación HTML → PDF (`page.pdf`):** Construir un HTML limpio (A4 con márgenes cómodos, `printBackground: true`, tipografía `Plus Jakarta Sans` / `DM Sans`, portada con la paleta del módulo o del ecosistema, bloques por sección con **Qué cambió**, **Qué revisar / probar** y la **captura real incrustada**).
   - **Ubicación de salida:** Guardar los PDFs generados en el directorio de artefactos de la conversación (o en `docs/` si se solicita versionar), nunca sueltos en la raíz de `happicasa/` o `proyectos/`.
   - **URLs en la guía:** Si la cliente va a revisar en staging, enlazar las rutas de `https://mangoapp.co/<modulo>/` (o `https://happicasard.com/<modulo>/` tras la migración), nunca rutas `localhost`.
