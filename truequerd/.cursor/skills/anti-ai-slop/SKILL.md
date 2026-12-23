---
name: anti-ai-slop
description: Dirección de arte intencional (basada en frontend-design) + higiene radical de código y arquitectura visual. Erradica emojis en UI, CSS/JS inline, card-itis, degradados SaaS genéricos y código espagueti. Activar obligatoriamente en toda tarea de frontend, diseño o refactorización UI/UX.
---

# Skill: Anti-AI Slop & Intentional Frontend Design

Antes de escribir o modificar cualquier línea de HTML, PHP de vista, CSS o JavaScript de interfaz, debes aplicar estrictamente estas reglas:

## 1. Dirección de Arte Intencional (Cero Convergencia Genérica)
- **Postura Estética Definida:** Nunca uses la estética genérica por defecto de plantillas SaaS (fondos gris frío `#f3f4f6`, degradados morado/azul neón, tarjetas blancas con sombras difusas pesadas `box-shadow: 0 10px 25px rgba(0,0,0,0.1)` o bordes redondeados uniformes sin jerarquía).
- **Contraste Tipográfico Real:** Combina siempre una fuente con carácter editorial/geométrico para títulos (`Plus Jakarta Sans` o `Fraunces` con tracking apretado `-0.02em`) y una fuente altamente legible para interfaz/datos (`DM Sans` o `Inter`).
- **Paleta Pigmentada y Coherente:** Respeta estrictamente los tokens definidos en `public/assets/css/tokens.css` (lienzo cálido `#F8F5EE`, superficie `#FFFFFF` con borde nítido `1.5px solid #E2DDD2`, primario `#14532D`, acento `#D95D39`, texto `#1C1917`).

## 2. Lista Negra Visual (Prohibiciones Absolutas)
- **CERO Emojis en la Interfaz:** Está terminantemente prohibido usar emojis (`🚀`, `📦`, `📍`, `⭐`, `🔄`, `✅`, `🌱`, etc.) en HTML, PHP, JS o mensajes de UI. Todo icono debe renderizarse mediante **Material Symbols Rounded** de Google Fonts:
  `<span class="material-symbols-rounded">nombre_icono</span>` (añadiendo la clase `.filled` cuando requiera relleno).
- **CERO "Card-itis":** Prohibido encerrar secciones completas dentro de una mega-tarjeta con sub-tarjetas adentro. Maximiza el *data-to-ink ratio* usando espacio negativo y líneas divisoras sutiles (`1px solid #E2DDD2`). Reserva las tarjetas con borde únicamente para ítems repetitivos de catálogo y modales.
- **CERO Hero Sections Inútiles:** En pantallas funcionales, lleva al usuario directo a la herramienta, buscador o catálogo vivo sin banners gigantes con frases vacías de marketing.
- **CERO Microcopy Robótico:** Prohibido textos de relleno tipo *"Revoluciona el intercambio"*, *"100% Confiable"* o *"Lorem ipsum"*. Usa español natural, directo y contextualizado al dominio del proyecto.

## 3. Higiene Estructural de Código (Zero-Spaghetti)
- **CERO CSS Inline:** Prohibido el atributo `style="..."` en etiquetas HTML/PHP y etiquetas `<style>` dentro de las vistas. Todo estilo vive exclusivamente en `public/assets/css/` usando variables CSS.
- **CERO JS Inline:** Prohibido `onclick="..."`, `onchange="..."` o bloques `<script>` incrustados en vistas. Toda lógica vive en módulos ES6 (`public/assets/js/`) usando `addEventListener` y atributos `data-*`.
- **Responsive Real:** En `< 768px`, usa navegación tipo App nativa (*Bottom Tab Bar*) y transforma cualquier tabla de datos en listas apiladas limpias sin scroll horizontal.
- **Empty States Accionables:** Toda lista o búsqueda sin resultados debe mostrar un icono Material Symbols de `48px`, explicación breve de 1 línea y un botón de acción primaria.
