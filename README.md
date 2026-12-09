# AutoPunto – Incremento 1

Tienda online + gestión de taller. Stack: PHP 8 (PDO), MySQL/MariaDB, HTML5, CSS3, JavaScript.

## Funcionalidades del Incremento 1
- Registro e inicio de sesión (contraseñas con `password_hash`, sesiones regeneradas, token CSRF)
- Roles: cliente, mecánico, administrador (control de acceso en cada página)
- Catálogo con categorías, paginación y ficha de producto
- Admin: CRUD de productos (baja lógica) y categorías
- Taller: CRUD de clientes (con búsqueda) y de vehículos asociados

## Instalación (XAMPP)
1. Copia la carpeta `autopunto` en `C:\xampp\htdocs\`.
2. Arranca Apache y MySQL desde el panel de XAMPP.
3. En phpMyAdmin, importa `sql/autopunto.sql` (crea la base de datos y los datos de prueba).
4. Si hace falta, ajusta `config/config.php` (copia de `config.example.php`).
5. Abre http://localhost/autopunto/

## Usuarios de prueba
| Rol | Email | Contraseña |
|---|---|---|
| Administrador | admin@autopunto.com | Admin1234 |
| Mecánico | mecanico@autopunto.com | Mecanico1234 |
| Cliente | cliente@autopunto.com | Cliente1234 |

## Estructura
```
index.php, producto.php, login.php, registro.php, logout.php
admin/     productos, categorías (solo admin)
taller/    clientes y vehículos (mecánico y admin)
includes/  bootstrap (PDO, sesión, helpers), header, footer
sql/       esquema y datos de prueba
assets/    css y js
```
> Sube `config/config.php` a GitHub solo si no contiene credenciales reales (añádelo a `.gitignore` en producción).
