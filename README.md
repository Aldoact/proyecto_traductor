# proyecto_traductor — Traductor de Náhuatl

Proyecto web Vue 3 + Vite, PHP 8.2/Apache y MySQL en Docker Compose. La página principal incluye un diccionario de demostración Náhuatl/Español, consulta de traducción, historial de sesión y envío de sugerencias en interfaz. El inicio de sesión y la administración de usuarios reutilizan la API PHP/MySQL.

## Inicio rápido
1. Instala Docker Desktop y abre una terminal en la carpeta del proyecto.
2. `docker compose up -d --build`
3. Inicializa las cuentas demo: `docker compose exec backend php scripts/seed_traductor.php`
4. Abre http://localhost:5173

## Accesos de demostración
- Administrador: **admin** / **Admin1234**
- Administrador de contenido: **adminservicios** / **Servicio1234**
- Usuario: **usuario** / **Usuario1234**

Todas las contraseñas son alfanuméricas. El diccionario incluido es demostrativo y no debe considerarse traducción lingüística validada.
