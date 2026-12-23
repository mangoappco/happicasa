# AGENT.md — Constitución de Ingeniería y Diseño para AmorPeludo

Este archivo define las reglas inquebrantables de arquitectura, código, interfaz y despliegue para **AmorPeludo**. Todo agente de IA o desarrollador humano debe leer y cumplir estas directrices antes de crear o modificar cualquier archivo.

---

## 1. IDENTIDAD DEL PROYECTO Y STACK TECNOLÓGICO
- **Proyecto:** AmorPeludo (Plataforma PWA de servicios animales verificados, adopciones responsables, rescate vial/organizaciones y donaciones estructuradas a centros veterinarios gratuitos en República Dominicana).
- **Backend:** PHP 8.2+ puro (`declare(strict_types=1);`), arquitectura MVC limpia, PDO con consultas preparadas nativas (`ATTR_EMULATE_PREPARES => false`).
- **Base de Datos:** MariaDB / MySQL (`utf8mb4_unicode_ci`, motor InnoDB).
- **Frontend:** HTML5 semántico, CSS3 modular puro (Variables CSS, Grid/Flexbox), JavaScript Vanilla ES6+ modular (`type="module"`). Cero frameworks frontend pesados (no React, no Vue, no Tailwind CDN, no Bootstrap).
- **Entornos:** Desarrollo local en XAMPP (`http://localhost/proyectos/amorpeludord`) y producción portable.

---

## 2. ARQUITECTURA DE CARPETAS Y SEPARACIÓN ESTRICTA

```text
/amorpeludord
├── AGENT.md                  # Fuente única de verdad
├── config/
│   ├── env.php               # Configuración local vs. producción
│   └── database.php          # Conexión PDO Singleton
├── app/
│   ├── Core/                 # Router, Controller, Model, Database, Session, Csrf, View, helpers
│   ├── Controllers/          # Lógica HTTP delgada (sin SQL)
│   ├── Models/               # Consultas PDO preparadas (sin HTML)
│   ├── Services/             # ImageUploader WebP, WhatsAppOTP
│   └── Views/
│       ├── layouts/          # main.php (header, bottom-nav, scripts globales)
│       ├── partials/         # Componentes reutilizables
│       └── pages/            # Vistas por módulo
├── database/
│   ├── schema.sql            # Estructura completa de tablas e índices (Fases 1-4)
│   └── seeds_rd.sql          # 32 Provincias, Municipios RD, Categorías de Servicios y Metas
├── public/                   # ÚNICA carpeta expuesta públicamente
│   ├── index.php             # Front Controller único
│   ├── .htaccess             # Reescritura y cabeceras de seguridad
│   ├── manifest.json         # PWA instalable
│   ├── service-worker.js     # Caché offline
│   └── assets/
│       ├── css/              # tokens.css, reset.css, layout.css, components.css, pages/
│       ├── js/               # app.js, api.js, modules/
│       └── img/defaults/     # Placeholders SVG minimalistas
└── storage/
    ├── uploads/              # Imágenes WebP (avatars, cedulas, licencias, mascotas, reportes)
    └── logs/                 # Logs de errores y OTP en desarrollo
```

### Reglas de Oro (Zero-Spaghetti)
1. **CERO CSS Inline:** Prohibido `style="..."` o `<style>` en vistas PHP/HTML.
2. **CERO JavaScript Inline:** Prohibido `onclick="..."`, `onchange="..."` o `<script>` en vistas.
3. **CERO SQL en Controladores o Vistas:** Toda consulta PDO reside en `app/Models/`.
4. **CERO HTML dentro de Models o Services.**
5. **Blindaje UTF-8 (`utf8mb4`):** Toda conexión PDO, respuesta HTML (`charset=utf-8`) y archivo `.sql` debe usar UTF-8 sin BOM con `SET NAMES utf8mb4`. En Windows/PowerShell, nunca pasar acentos inline a `mysql.exe -e`; importar siempre archivos `.sql` UTF-8 vía PDO o `SOURCE`.
6. **Consistencia UI en Vistas de Detalle:** Todo botón de regreso debe usar el parcial reutilizable `app/Views/partials/_back_button.php` (`.ap-back-bar` + `.btn.btn-secondary.btn-auto.btn-sm`) para garantizar tamaño y margen inferior (`20px`) idénticos en todas las fases.
7. **Estándar Material Design 3 en Catálogos (Fases 1–4):** Todo catálogo filtrable debe usar estrictamente la arquitectura M3 en 4 bloques: `.ap-hero` compacto → `.catalog-search-bar` oficial M3 (`.catalog-search-box` + `.btn.btn-primary.catalog-search-btn` separados) → `.ap-category-strip` en 1 sola fila horizontal → `.ap-secondary-filters` con controles de `44px` y radio `12px`, sin duplicar en `<select>` la dimensión ya mostrada como píldoras.

---

## 3. REGLAS VISUALES ANTI-AI SLOP
1. **CERO Emojis en la Interfaz:** Usar exclusivamente **Material Symbols Rounded** de Google Fonts.
2. **Tokens Oficiales (`tokens.css`):** Lienzo crema cálido (`#F8F5EE`), Superficie (`#FFFFFF` con borde `1.5px solid #E2DDD2`), Primario Verde Salvia/Bosque (`#1B4332`), Acento Terracota/Ámbar (`#D95D39`), Texto Carbón (`#1C1917`). Tipografías: `Plus Jakarta Sans` + `DM Sans`.
3. **Cero "Card-itis" y Cero ruido social:** Alto *data-to-ink ratio*, sin muros sociales ni comentarios libres en donaciones.
4. **Mobile-First Real:** Bottom Tab Bar fija en `< 768px`.

---

## 4. FASES DEL PROYECTO AMORPELUDO
- **Fase 1 (MVP Activo):** Login OTP WhatsApp, Registro/Catálogo de Proveedores de Servicios Animales (Paseadores, Cuidado en casa, Hospedaje, Estética/Grooming, Veterinaria a domicilio) con filtros RD, Verificación Escalonada (Cédula + Licencia/Exequátur Veterinario obligatorio para veterinarios) y Panel `/admin/verificaciones`.
- **Fase 2:** Catálogo de Adopción (`/adopciones`) con estado clínico transparente y Solicitud de Adopción estructurada.
- **Fase 3:** Directorio de Organizaciones (`/organizaciones`), Brigada de Levantamiento Vial (`/brigada-vial`), Feed de Alertas de Rescate (`/alertas`) y Guías Educativas (`/cuidados`).
- **Fase 4:** Donaciones para Centros Veterinarios Gratuitos (`/donaciones-centros`) con metas por municipio y registro estructurado (cero texto libre/comentarios/memes).
