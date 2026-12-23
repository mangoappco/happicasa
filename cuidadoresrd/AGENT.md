# AGENT.md — Constitución de Ingeniería y Diseño para HappiCasaRD · CuidadoresRD

Este archivo define las reglas inquebrantables de arquitectura, código, interfaz y negocio para **HappiCasaRD · CuidadoresRD** (`care`).

---

## 1. STACK Y ARQUITECTURA
- **Backend:** PHP 8.2+ puro (`declare(strict_types=1);`), MVC limpio (`app/Core/`, `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Views/`), PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`).
- **Base de Datos:** `care_db` con 32 provincias y 85 municipios de República Dominicana.
- **Sesión aislada:** `CARE_SESSID` (independiente de `TRUEQUERD_SESSION` y `AMORPELUDO_SESSION`).
- **Reglas Zero-Spaghetti:** Cero CSS inline (`style=""`/`<style>`), cero JS inline (`onclick=""`/`<script>`), cero SQL en controladores/vistas, cero HTML en modelos/servicios y blindaje UTF-8 (`utf8mb4`, sin acentos inline en `mysql.exe -e`).

---

## 2. IDENTIDAD VISUAL Y MATERIAL DESIGN 3
- **Cero Emojis en la UI:** Usar exclusivamente **Material Symbols Rounded** de Google Fonts.
- **Paleta en `tokens.css`:**
  - Lienzo cálido: `#F8F6F2`
  - Superficie: `#FFFFFF` (borde `1.5px solid #E2DDD2`)
  - Primario Verde Salvia Profundo / Petrol: `#134E4A`
  - Acento Terracota Cálido: `#C2410C`
  - Acento Dorado Suave (certificaciones): `#B45309`
  - Texto Carbón: `#1C1917`
  - Tipografías: `Plus Jakarta Sans` + `DM Sans`.
- **Consistencia UI:** Barra de búsqueda oficial M3 (`.catalog-search-bar`), filtros de embudo sin duplicidad y `_back_button.php` en vistas de detalle.

---

## 3. REGLAS CRÍTICAS DE NEGOCIO
1. **Liquidación Transparente (`9% / 91%`):**
   - `pago_familia = subtotal - descuento` (sin cargos extra encima).
   - `retencion_plataforma = round($pago_familia * 0.09, 2)`.
   - `pago_proveedor = round($pago_familia * 0.91, 2)`.
2. **Visibilidad del Nivel 5 (`visible_on_main = 0`):**
   - **Legado y Homenaje (`Homenajes de Vida`)** NO aparece como tarjeta comercial en la portada principal; vive exclusivamente en `/homenajes-de-vida` con Muro Conmemorativo (`RD$ 0`) y solicitud de evaluación previa con descuento preferencial para familias activas/previas.
3. **Posicionamiento Híbrido:** Proveedores seleccionan múltiples niveles de paquete y eligen entre tarifa sugerida del paquete o tarifa libre personalizada.
