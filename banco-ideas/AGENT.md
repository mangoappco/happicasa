# AGENT.md — Constitución de Ingeniería y Diseño para HappiCasaRD · Banco de Ideas RD

Este archivo define las reglas inquebrantables de arquitectura, código, interfaz y negocio para **HappiCasaRD · Banco de Ideas RD** (`banco-ideas`).

---

## 1. STACK Y ARQUITECTURA
- **Backend:** PHP 8.2+ puro (`declare(strict_types=1);`), MVC limpio (`app/Core/`, `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Views/`), PDO nativo (`ATTR_EMULATE_PREPARES => false`, `utf8mb4_unicode_ci`).
- **Base de Datos:** `banco_ideas_db` con 32 provincias y 85 municipios de República Dominicana.
- **Sesión aislada:** `BANCOIDEAS_SESSID` (independiente de `TRUEQUERD_SESSION`, `AMORPELUDO_SESSION` y `CARE_SESSID`).
- **Reglas Zero-Spaghetti:** Cero CSS inline (`style=""`/`<style>`), cero JS inline (`onclick=""`/`<script>`), cero SQL en controladores/vistas, cero HTML en modelos/servicios y blindaje UTF-8 (`utf8mb4`).

---

## 2. IDENTIDAD VISUAL Y MATERIAL DESIGN 3
- **Cero Emojis en la UI:** Usar exclusivamente **Material Symbols Rounded** de Google Fonts.
- **Paleta en `tokens.css`:**
  - Lienzo cálido: `#F8F6F2`
  - Superficie: `#FFFFFF` (`1.5px solid #E2DDD2`)
  - Primario Azul Índigo Profundo / Cívico: `#1E3A5F`
  - Acento Ámbar / Terracota Innovación: `#D95D39`
  - Éxito / Avance: `#14532D`
  - Texto Carbón: `#1C1917`
  - Tipografías: `Plus Jakarta Sans` + `DM Sans`.

---

## 3. REGLAS CRÍTICAS DE NEGOCIO
1. **Protección Intelectual y Privacidad Granular:**
   - Checkbox legal obligatorio antes de publicar (la plataforma registra sello de tiempo y autoría, pero no sustituye el registro legal ante ONAPI).
   - Visibilidad configurable (`resumen_publico` oculta `solucion_propuesta` y `idea_adjuntos` privados hasta aprobar colaborador; `abierta_completa` muestra todo).
   - Huella SHA-256 (`idea_hash`) + `hash_timestamp` generados al crear la idea.
2. **Colaboración Estructurada:** 5 intenciones cerradas con mensaje privado al creador; el contacto del solicitante permanece oculto hasta que el creador apruebe la solicitud.
3. **Puente Nativo con TruequeRD:** Enlace accionable *"Materializar en TruequeRD"* hacia `../truequerd/catalogo?q=...` sin duplicar lógica de trueque.
4. **Curaduría Híbrida:** Ranking de *Ideas Destacadas* combinando apoyo comunitario + colaboraciones reales + sello editorial administrativo.
