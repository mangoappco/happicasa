---
name: anti-ai-slop
description: Dirección de arte intencional + higiene radical de código y arquitectura visual para AmorPeludo. Erradica emojis en UI, CSS/JS inline, card-itis, degradados SaaS genéricos y código espagueti.
---

# Skill: Anti-AI Slop & Intentional Frontend Design (AmorPeludo)

Antes de escribir o modificar cualquier línea de HTML, PHP de vista, CSS o JavaScript de interfaz, aplica estrictamente estas reglas:

1. **Paleta Oficial (`public/assets/css/tokens.css`):** Lienzo cálido `#F8F5EE`, superficie `#FFFFFF` con borde `1.5px solid #E2DDD2`, primario `#1B4332`, acento `#D95D39`, texto `#1C1917`. Tipografías: `Plus Jakarta Sans` + `DM Sans`.
2. **CERO Emojis en la Interfaz:** Todo icono usa **Material Symbols Rounded** (`<span class="material-symbols-rounded">...</span>`).
3. **CERO "Card-itis" y CERO Ruido Social:** Maximiza el *data-to-ink ratio* usando divisores de `1px solid #E2DDD2` y espacio negativo. Prohibido crear muros sociales o campos de texto libre en donaciones.
4. **CERO CSS/JS Inline:** Prohibido `style="..."`, `<style>`, `onclick="..."`, `onchange="..."` o `<script>` en vistas.
5. **Responsive Real:** Bottom Tab Bar fija en `< 768px` y listas limpias sin tablas horizontales rotas.
