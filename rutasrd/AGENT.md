# AGENT.md — Constitución de Ingeniería y Diseño para HappiCasaRD · RutasRD

Este archivo define las reglas inquebrantables de arquitectura, código, interfaz y negocio para **HappiCasaRD · RutasRD** (`rutasrd`).

---

## 1. STACK Y ARQUITECTURA
- **Backend:** PHP 8.2+ puro (`declare(strict_types=1);`), MVC limpio (`app/Core/`, `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Views/`), PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`).
- **Base de Datos:** `rutasrd_db` con 32 provincias y 85 municipios de República Dominicana.
- **Sesión aislada:** `RUTASRD_SESSID` (independiente de `TRUEQUERD_SESSION`, `AMORPELUDO_SESSION`, `CARE_SESSID` y `BANCOIDEAS_SESSID`).
- **Reglas Zero-Spaghetti:** Cero CSS inline (`style=""`/`<style>`), cero JS inline (`onclick=""`/`<script>`), cero SQL en controladores/vistas, cero HTML en modelos/servicios y blindaje UTF-8 (`utf8mb4`).

---

## 2. IDENTIDAD VISUAL Y MATERIAL DESIGN 3
- **Cero Emojis en la UI:** Usar exclusivamente **Material Symbols Rounded** de Google Fonts.
- **Paleta en `tokens.css`:**
  - Lienzo cálido: `#F8F6F2`
  - Superficie: `#FFFFFF` (borde `1.5px solid #E2DDD2`)
  - Primario Cian Ruta: `#0E7490` (contenedor `#CFFAFE`, texto `#164E63`)
  - Acento Dorado / Ámbar: `#D97706`
  - Texto Carbón: `#1C1917`
  - Tipografías: `Plus Jakarta Sans` + `DM Sans`.

---

## 3. REGLAS CRÍTICAS DE NEGOCIO (CARPOOLING RD)
1. **Comisión Justa 9 % Dividida (4.5 % + 4.5 %):**
   - `base_subtotal = seats_booked * base_price_per_seat`
   - `passenger_fee = round(base_subtotal * 0.045, 2)`
   - `driver_fee = round(base_subtotal * 0.045, 2)`
   - `platform_total_fee = round(passenger_fee + driver_fee, 2)`
   - `passenger_total_paid = round(base_subtotal + passenger_fee, 2)`
   - `driver_net_payout = round(base_subtotal - driver_fee, 2)`
2. **Seguridad y Privacidad:** Verificación obligatoria de cédula, licencia y matrícula (`verification_status = 'approved'`) antes de publicar rutas; ocultar `plate_number` y teléfono hasta reserva confirmada; PIN de 4 dígitos para confirmar abordaje.
3. **Anti-Competencia Desleal:** Máximo 2 viajes por día por vehículo y máximo 4 asientos por viaje.
4. **Reseñas Mutuas:** `UNIQUE (booking_id, reviewer_id)` en `carpool_reviews`.
