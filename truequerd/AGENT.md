# AGENT.md — Constitución de Ingeniería y Diseño para TruequeRD

Este archivo define las reglas inquebrantables de arquitectura, código, interfaz y despliegue para **TruequeRD**. Todo agente de IA o desarrollador humano debe leer y cumplir estas directrices antes de crear o modificar cualquier archivo.

---

## 1. IDENTIDAD DEL PROYECTO Y STACK TECNOLÓGICO
- **Proyecto:** TruequeRD (Plataforma PWA de economía circular, trueque de bienes/talentos y comercio comunitario geolocalizado en República Dominicana).
- **Backend:** PHP 8.2+ puro (strict types: `declare(strict_types=1);`), arquitectura MVC limpia, PDO con consultas preparadas.
- **Base de Datos:** MariaDB / MySQL (`utf8mb4_unicode_ci`, motor InnoDB).
- **Frontend:** HTML5 semántico, CSS3 modular puro (Variables CSS, Grid/Flexbox), JavaScript Vanilla ES6+ modular (`type="module"`). Cero frameworks frontend pesados (no React, no Vue, no Tailwind CDN, no Bootstrap).
- **Entornos:** Desarrollo local en XAMPP (`http://localhost/proyectos/truequerd`) y producción portable mediante **Docker** (`Dockerfile` + `docker-compose.yml`) o hosting Linux estándar.

---

## 2. ARQUITECTURA DE CARPETAS Y SEPARACIÓN ESTRICTA DE RESPONSABILIDADES

```text
/truequerd
├── AGENT.md                  # Este documento (fuente única de verdad)
├── Dockerfile                # Imagen PHP 8.2-Apache + extensiones (pdo_mysql, gd)
├── docker-compose.yml        # Orquestación App + MariaDB + Volúmenes persistentes
├── .env.example              # Plantilla de variables de entorno
├── config/
│   ├── env.php               # Carga de configuración y detección local vs. producción
│   └── database.php          # Conexión PDO Singleton
├── app/
│   ├── Core/                 # Router, Controller base, Auth, CSRF, Response JSON
│   ├── Controllers/          # Lógica de entrada/salida HTTP (delgados, sin SQL)
│   ├── Models/               # Acceso a datos y consultas PDO (sin HTML)
│   ├── Services/             # Lógica de negocio (WhatsAppOTP, ImageWebP, QRPin, DockerHealth)
│   └── Views/
│       ├── layouts/          # main.php (header, bottom-nav, scripts globales)
│       ├── partials/         # Componentes reutilizables (tarjetas, alertas, modales)
│       └── pages/            # Vistas específicas por módulo
├── database/
│   ├── schema.sql            # Estructura completa de tablas e índices
│   └── seeds_rd.sql          # 32 Provincias, Municipios, Categorías y Zonas Seguras RD
├── public/                   # ÚNICA carpeta expuesta públicamente (DocumentRoot)
│   ├── index.php             # Front Controller único
│   ├── .htaccess             # Reescritura de URLs limpias y cabeceras de seguridad
│   ├── manifest.json         # Configuración PWA instalable
│   ├── service-worker.js     # Estrategia offline y caché de assets
│   └── assets/
│       ├── css/
│       │   ├── tokens.css    # Variables globales (colores, tipografía, espaciado, radios)
│       │   ├── reset.css     # Normalización base
│       │   ├── layout.css    # Estructura general, Header Desktop y Bottom Tab Bar Mobile
│       │   ├── components.css# Botones, badges, tarjetas, inputs, modales, skeletons
│       │   └── pages/        # CSS específico por vista (ej. catalog.css, profile.css, chat.css)
│       ├── js/
│       │   ├── app.js        # Inicialización global, registro de Service Worker, CSRF helper
│       │   ├── api.js        # Wrapper centralizado de fetch() con manejo de errores JSON
│       │   └── modules/      # Lógica aislada (whatsapp-card.js, chat-poll.js, qr-pin.js)
│       └── img/              # Iconos PWA y recursos estáticos propios
└── storage/
    ├── uploads/              # Imágenes subidas (persistido como volumen en Docker)
    └── logs/                 # Logs de errores y OTP en modo desarrollo
```

### Reglas de Oro de Separación (Zero-Spaghetti)

1. **CERO CSS Inline:** Está terminantemente prohibido usar el atributo `style="..."` en etiquetas HTML/PHP o etiquetas `<style>` dentro de las vistas. Todo estilo vive exclusivamente dentro de `public/assets/css/`.
2. **CERO JavaScript Inline:** Está terminantemente prohibido usar `onclick="..."`, `onchange="..."` o bloques `<script>` largos dentro de archivos `.php`. Todo comportamiento vive en `public/assets/js/` usando `addEventListener` y atributos `data-*`.
3. **CERO SQL en Controladores o Vistas:** Todas las consultas a base de datos residen exclusivamente en `app/Models/` usando sentencias preparadas (`prepare` / `execute`).
4. **CERO HTML dentro de Models o Services:** Los servicios y modelos devuelven arrays asociativos, objetos DTO o respuestas JSON; nunca concatenan etiquetas HTML.

---

## 3. REGLAS RADICALES CONTRA EL "AI SLOP" VISUAL Y DE UX

1. **CERO Emojis en la Interfaz:** Está prohibido usar emojis (`🔄`, `📦`, `📍`, `⭐`, `🌱`, etc.) en HTML, PHP, JS o mensajes de UI. Todo icono debe usar **Material Symbols Rounded** de Google Fonts:
`<span class="material-symbols-rounded">nombre_icono</span>` (o con clase `.filled` para insignias de verificación y estrellas).
2. **Prohibida la Estética Genérica SaaS:**
* Nada de fondos gris frío (`#f3f4f6`), degradados morado/azul neón, ni tarjetas blancas con sombras difusas genéricas.
* Usa exclusivamente los tokens de `tokens.css`: Lienzo cálido suave (`#F4F1EC`), Superficies blancas (`#FFFFFF`) con bordes definidos (`1.5px solid #E8E2D8`), Acentos táctiles medios (`#DAD3C6`), Sombras 3D físicas (`#CFC7B8`), Verde Bosque / Ceiba (`#14532D`) como primario, Terracota (`#D95D39`) como acento de acción y Carbón (`#1C1917`) para texto.

3. **Data-to-Ink Ratio y Cero "Card-itis":**
* No encierres secciones completas dentro de una mega-tarjeta con sub-tarjetas adentro. Usa espacio en blanco y divisores sutiles (`1px solid #E8E2D8`). Reserva las tarjetas con borde para los ítems del catálogo y modales.

4. **Sin "Hero Sections" Inútiles:**
* La pantalla principal abre directamente en el buscador, filtros por provincia/municipio y catálogo vivo de trueques.

5. **Microcopy Local y Accionable:**
* Prohibido textos de relleno tipo *"Revoluciona el intercambio"*, *"100% Confiable"* o *"Lorem ipsum"*. Usa español directo adaptado a República Dominicana.

6. **Estados Vacíos (Empty States) Obligatorios:**
* Toda lista o filtro sin resultados debe mostrar un icono Material Symbols de `48px`, explicación breve de 1 línea y un botón de acción directa.

7. **Mobile-First Real:**
* En `< 768px`, navegación mediante **Bottom Tab Bar** fija (`Explorar`, `Publicar`, `Trueques`, `Perfil`). Cero tablas horizontales rotas en móvil; usar listas apiladas limpias.

---

## 4. SEGURIDAD, RENDIMIENTO Y PORTABILIDAD (XAMPP + DOCKER)

1. **Rutas Portables (`BASE_URL`):**
* Nunca hardcodear `http://localhost/truequerd` ni rutas absolutas fijas en CSS/JS/PHP. Toda URL interna debe generarse mediante el helper `url('/ruta')` o `asset('/css/tokens.css')` basado en la configuración de entorno.

2. **Protección CSRF y XSS:**
* Todo formulario `POST/PUT/DELETE` y petición `fetch()` mutadora debe validar el token CSRF de sesión.
* Toda salida de texto generado por usuarios en vistas PHP debe escapar caracteres con `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')` mediante el helper corto `e($val)`.

3. **Optimización de Imágenes:**
* Toda imagen subida por usuarios debe validarse por MIME real (`finfo_file`), redimensionarse (máx. `1200px` de ancho) y convertirse automáticamente a `.webp` usando la extensión PHP `GD` antes de guardarse en `storage/uploads/`.

4. **Preparación para Contenedores (Docker-Ready):**
* Toda configuración sensible (host BD, usuario, clave, modo debug, API keys de WhatsApp) debe leerse desde variables de entorno (`getenv()` / `$_ENV`) con valores por defecto seguros para XAMPP local.
* Los archivos generados por usuarios (`storage/uploads/`) nunca deben mezclarse dentro de `public/assets/` para permitir montar volúmenes persistentes limpios en Docker sin perder archivos al reconstruir contenedores.

---

## 5. DOMINIO DE NEGOCIO TRUEQUERD (CONTROL DE FASES)

Respeta estrictamente el alcance por fases para no saturar la interfaz inicial:

* **Fase 1 (MVP Activo):** Acceso OTP WhatsApp (con simulador local en desarrollo), Perfil con Provincia/Municipio RD y KYC por niveles, Publicación de Bienes/Talentos, Catálogo filtrado, Generador de Tarjeta Canvas `1080x1920` para Estados de WhatsApp, Propuestas (Directo o Mixto con RD$), Chat con Zonas Seguras RD, Cierre por PIN/QR, Reputación e Impulsor *"Disponible Hoy"* (M2).
* **Fase 2 (Estructural):** Roles Comercio B2B (M1), Banners hipersegmentados por provincia (M3) y Envío Interprovincial con tracking (M4).
* **Fase 3 (Diferido / Compacto):** Wallet Comunitaria *"Trukes"* (M5) para trueque triangular. Mantener su presencia discreta en UI hasta activar su módulo completo.

---

## 6. PROTOCOLO DE TRABAJO PARA EL AGENTE IA

1. **Antes de escribir código:** Verifica qué archivos ya existen en `public/assets/css/` y `app/Core/` para reutilizar helpers y clases existentes en lugar de duplicar código.
2. **Modificaciones quirúrgicas:** Al editar una vista o módulo, entrega archivos completos o bloques exactos sin omitir imports ni romper contratos de funciones existentes.
3. **Autoverificación antes de responder:** Confirma que tu respuesta no introdujo ni un solo `style=""`, ni un solo emoji, ni consultas SQL fuera de `app/Models/`, ni rutas rotas.
