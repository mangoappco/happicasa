# Auditoría M3 — TruequeRD

**Fecha:** 2026-11-29  
**Alcance:** Vistas PHP, CSS modular y módulos JS tras la migración a Material Design 3.  
**Método:** Comparación estática entre clases usadas en `app/Views/**/*.php` y selectores definidos en `public/assets/css/**/*.css`, más revisión de selectores usados por `public/assets/js/modules/*.js`.

---

## 1. Resumen ejecutivo

- Se detectaron **17 vistas** con clases CSS inexistentes en la capa M3.
- Se detectaron **~70 clases de vista** sin definición CSS (muchas repetidas entre vistas).
- Se detectaron **3 módulos JS** con selectores desincronizados respecto al CSS M3 (`chat.js`, `gallery.js`, `barter-mode.js`).
- Hay **utilities globales faltantes** usadas transversalmente: `icon-primary`, `icon-accent`, `detail-back-link`, `flex-wrap`, `mt-4`.
- La causa raíz es una **migración parcial/inconsistente**: el CSS M3 renombró clases (por ejemplo `product-user` vs `product-author`, `barter-mode-btn` vs `proposal-mode-card`, `chat-bubble` vs `msg-item`), pero las vistas y parte del JS siguen usando los nombres anteriores.

> Impacto visual esperado: tarjetas sin estilo interno, iconos sin color, galerías sin resaltado activo, chat sin burbujas, métricas de admin sin layout, formularios de publicación sin resaltado de selección.

---

## 2. Problemas globales (transversales)

Clases usadas en múltiples vistas y **no definidas en ningún CSS**:

| Clase | Uso típico | Impacto |
|---|---|---|
| `icon-primary` | Iconos Material Symbols en vistas y admin | Iconos sin color primario |
| `icon-accent` | Iconos de acción/boost | Iconos sin color terracota |
| `detail-back-link` | Enlaces “Volver” en auth, barter, catalog | Enlaces sin estilo de chip |
| `flex-wrap` | Utilidad de wrap en flex containers | Contenedores no hacen wrap |
| `mt-4` | Espaciado superior | Margen superior inexistente |
| `primary` / `accent` / `green` | Color de texto en métricas | Números sin color semántico |

También se detectó un estilo inline generado por JS (violación menor de la constitución):

- `public/assets/js/modules/stepper.js` genera `<img style="max-height: 140px; ...">`.

---

## 3. Desincronización vistas ↔ CSS por módulo

### 3.1 Catálogo

**`app/Views/catalog/index.php`** (7 clases indefinidas)
- `catalog-wrap`
- `product-action-btn-wrap`
- `product-author-name`
- `product-author-wrap`
- `product-price`
- `product-seeking`
- `product-verified-badge`

**`app/Views/catalog/detail.php`** (25 clases indefinidas) — vista más afectada
- `detail-top-nav`, `detail-back-link`, `detail-card`, `detail-media-hero`, `detail-hero-img`, `detail-hero-badges`
- `detail-gallery-strip`, `detail-gallery-thumb`
- `detail-body`, `detail-title-row`, `detail-location-row`
- `detail-price-box`, `detail-price-rd`, `detail-price-trukes`
- `detail-seeking-box`, `detail-seeking-label`, `detail-seeking-text`, `detail-seeking-mode`
- `detail-desc-block`, `detail-desc-text`, `detail-spec-grid`
- `detail-author-card`, `detail-author-wrap`, `detail-author-name`
- `icon-primary`

> El CSS M3 define nombres distintos: `detail-content-card`, `detail-main-img-box`, `detail-thumbs-strip`, `detail-thumb`, `detail-owner-card`, etc.

**`app/Views/catalog/create.php`** (10)
- `step-content`, `detail-seeking-box`, `detail-seeking-label`, `proposal-mode-card`, `proposal-mode-title`, `proposal-mode-desc`, `proposal-modes-grid`
- `product-author-name`, `profile-logout-bar`, `icon-accent`

**`app/Views/catalog/boost.php`** (9)
- `proposal-mode-card`, `proposal-mode-title`, `proposal-mode-desc`, `proposal-modes-grid`
- `detail-price-rd`, `detail-desc-text`, `form-card-container`
- `icon-accent`, `icon-primary`

**`app/Views/catalog/my_publications.php`** (2)
- `icon-accent`, `icon-primary`

### 3.2 Trueques / Chat

**`app/Views/barter/chat.php`** (11)
- `chat-window`, `chat-messages-box`, `chat-input-form`
- `msg-item`, `msg-system`, `msg-text`, `msg-time`
- `deal-status-bar`, `delivery-panel`, `pin-display-badge`
- `icon-primary`

> El CSS M3 define `chat-bubble`, `chat-bubble-row`, `chat-messages-wrap`; el JS `chat.js` depende de `msg-item`/`msg-mine`/`msg-other`/`msg-system`.

**`app/Views/barter/create.php`** (13)
- `proposal-mode-card`, `proposal-mode-title`, `proposal-mode-desc`, `proposal-modes-grid`
- `proposal-mixed-panel`, `proposal-items-select-list`, `proposal-item-checkbox-row`, `proposal-item-checkbox-img`
- `proposal-target-content`, `proposal-target-img`
- `detail-back-link`, `product-seeking`, `icon-primary`

> El CSS M3 define `barter-mode-btn`, `proposal-target-card`; el JS `barter-mode.js` depende de `proposal-mode-card` + `active`.

**`app/Views/barter/index.php`** (1)
- `icon-primary`

### 3.3 Perfil

**`app/Views/profile/index.php`** (8)
- `profile-actions-grid`, `profile-logout-bar`, `profile-logout-link`
- `profile-wallet-label`, `profile-wallet-row`, `profile-wallet-tag`
- `icon-accent`, `icon-primary`

> El CSS M3 define `profile-actions-strip`.

**`app/Views/profile/edit.php`** (6)
- `form-card-container`, `avatar-preview-row`
- `form-action-buttons`, `form-action-btn-primary`, `form-action-btn-secondary`
- `icon-primary`

**`app/Views/profile/kyc.php`** (6)
- `form-card-container`, `form-action-buttons`, `form-action-btn-primary`, `form-action-btn-secondary`
- `icon-primary`, `product-author-name`

### 3.4 Admin

**`app/Views/admin/index.php`** (12)
- `metric-card-header`, `metric-card-label`, `metric-card-number`, `metric-card-footer`
- `metric-card-accent`, `metric-card-primary`
- `accent`, `green`, `primary`, `icon-accent`, `icon-primary`
- `product-author-name`

> El CSS M3 define `metric-card-bordered`, `metric-card-gold`, `metric-card-green`, `metric-card-terracotta`, pero no `accent/primary` ni las subpartes.

**`app/Views/admin/banners.php`** (5)
- `admin-banner-preview-thumb`, `proposal-items-select-list`
- `flex-wrap`, `icon-primary`, `mt-4`

**`app/Views/admin/destacados.php`** (8)
- `chat-input-form`, `detail-price-rd`, `proposal-items-select-list`, `proposal-target-img`
- `flex-wrap`, `icon-accent`, `icon-primary`, `mt-4`

**`app/Views/admin/kyc.php`** (6)
- `admin-banner-preview-thumb`, `chat-input-form`, `proposal-items-select-list`
- `flex-wrap`, `icon-primary`, `mt-4`

**`app/Views/admin/moderacion.php`** (3)
- `chat-input-form`, `flex-wrap`, `mt-4`

**`app/Views/admin/_nav.php`** (falsos positivos por ternarios PHP; sin clases críticas nuevas)

### 3.5 Auth

**`app/Views/auth/verify_otp.php`** (3)
- `detail-back-link`, `icon-primary`, `product-price`

---

## 4. Desincronización JS ↔ CSS

| Módulo | Selector usado | Clase CSS M3 equivalente | Estado |
|---|---|---|---|
| `chat.js` | `.msg-item`, `.msg-mine`, `.msg-other`, `.msg-system` | `chat-bubble`, `chat-bubble-row.mine/other` | Desincronizado |
| `gallery.js` | `.detail-gallery-thumb.active` | `.detail-thumb.active` | Desincronizado |
| `barter-mode.js` | `.proposal-mode-card.active` | `.barter-mode-btn.active` | Desincronizado |
| `stepper.js` | `.step-indicator.active/.completed` | Definido en CSS | OK |
| `boost.js` | IDs `seccion-banco`, `seccion-trukes` | N/A (JS puro) | OK |

---

## 5. Severidad

| Prioridad | Vistas / módulos | Motivo |
|---|---|---|
| **P0 (crítico)** | `catalog/detail.php`, `barter/chat.php`, `barter/create.php` | Núcleo de conversión y negociación; chat sin burbujas, galería sin highlight |
| **P1 (alto)** | `catalog/index.php`, `catalog/create.php`, `profile/index.php`, `admin/index.php` | Home, publicación, perfil y dashboard admin |
| **P2 (medio)** | `catalog/boost.php`, `profile/edit.php`, `profile/kyc.php`, admin banners/destacados/moderacion/kyc | Formularios y paneles admin |
| **P3 (bajo)** | `catalog/my_publications.php`, `barter/index.php`, `auth/verify_otp.php` | Solo iconos/espaciados menores |

---

## 6. Recomendación de corrección

Elegir una sola fuente de verdad:

**Opción A (recomendada): actualizar vistas/JS a los nombres M3 ya definidos en CSS.**  
Menos CSS nuevo, más coherente con el design system. Requiere renombrar clases en vistas y ajustar `chat.js`, `gallery.js`, `barter-mode.js`.

**Opción B: mantener nombres de vistas y agregar aliases en CSS.**  
Menos cambios en vistas, pero duplica estilos y aumenta deuda.

Pasos sugeridos:
1. Crear utilities faltantes (`icon-primary`, `icon-accent`, `detail-back-link`, `flex-wrap`, `mt-4`) en `components.css` o `tokens.css`.
2. Alinear `catalog/detail.php` con selectores `detail-*` existentes (o viceversa).
3. Alinear chat (`msg-*` ↔ `chat-bubble*`) y actualizar `chat.js`.
4. Alinear barter create (`proposal-mode-*` ↔ `barter-mode-btn`) y actualizar `barter-mode.js`.
5. Alinear galería (`detail-gallery-thumb` ↔ `detail-thumb`) y actualizar `gallery.js`.
6. Completar métricas de admin (`metric-card-*` subpartes + `accent/primary`).
7. Eliminar el inline `style=` de `stepper.js`.

---

## 7. Notas de validación

- `php -l` pasa en todos los archivos PHP.
- No se detectaron `style=""` inline en vistas.
- No se detectaron `onclick/onchange` inline en vistas.
- La auditoría es estática: no valida renderizado real con datos ni responsive. Se recomienda prueba visual en XAMPP/Docker tras aplicar correcciones.

---

## 8. Correcciones aplicadas

Se aplicó una **capa de compatibilidad M3** (`public/assets/css/compat-m3.css`) importada globalmente en `app.css` y `design-system.css`. Esta capa define todas las clases faltantes detectadas (utilities, contenedores, métricas, chat, detalle, propuestas, perfil, formularios, admin) usando tokens M3, sin reescribir las vistas.

Además:
- Se eliminó el único `style=""` inline generado por JS (`stepper.js`), reemplazado por la clase `.preview-thumb`.
- Se mantuvieron los selectores JS existentes (`msg-*`, `detail-gallery-thumb`, `proposal-mode-card`) añadiendo soporte CSS, evitando romper la interactividad.

**Resultado:** las 17 vistas afectadas ahora tienen estilos para las clases que usaban, y los módulos JS siguen funcionando sin cambios de selector.

*Generado por auditoría automática de clases CSS vs vistas M3.*