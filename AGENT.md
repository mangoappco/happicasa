# AGENT.md — Raíz del Monorepo HappiCasaRD

Antes de modificar cualquier archivo o proyecto del ecosistema **HappiCasaRD** (`happicasard`, `cuidadoresrd`, `amorpeludord`, `truequerd`, `banco-ideas`, `rutasrd`):

1. **Lee [`CONTEXTO.md`](./CONTEXTO.md)** en esta misma raíz para cargar el mapa completo de carpetas, bases de datos, sesiones aisladas, paleta de colores, reglas de negocio y pendientes.
2. **Lee el `AGENT.md` local** (y `.agent/skills/anti-ai-slop/SKILL.md`, si existe) dentro de la subcarpeta del módulo que vayas a intervenir antes de editar código o vistas.
3. **Reglas inquebrantables:**
   - PHP 8.2+ (`declare(strict_types=1);`), PDO nativo, CSRF, XSS `e()`, UTF-8 sin BOM.
   - **0 CSS inline**, **0 JS inline**, **0 emojis en la UI** (solo *Material Symbols Rounded*).
   - Nunca subir credenciales reales (`.env`, `config/env.local.php`) ni archivos pesados (`storage/uploads/`, `storage/private/`, `*.zip`, `node_modules/`) al repositorio Git.
   - **Regla de Deploy:** Todo archivo `.zip` y `.sql` generado para despliegue debe guardarse obligatoriamente dentro de `deploy/` en esta raíz (`happicasa/deploy/`), nunca suelto en `proyectos/` ni en la raíz de `happicasa/`.
