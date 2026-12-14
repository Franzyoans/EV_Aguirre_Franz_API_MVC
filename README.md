# YoaPoint – Panel web + API REST (PHP · MVC · MySQL)

Evaluación Integral – Programación Web Básica (ISIL) · Aguirre Adrianzen Franz Yoans
Escenario B: proyecto con **interfaz (sesión + dashboard)** y **APIs**.

## Instalación en XAMPP
1. Copiar la carpeta `yoapoint_api` en `C:\xampp\htdocs\`.
2. Iniciar **Apache** y **MySQL** desde el panel de XAMPP.
3. En phpMyAdmin (`http://localhost/phpmyadmin`) importar `database/yoapoint.sql` (crea la base `yoapoint` con datos de prueba).
4. Copiar `.env.example` como `.env` (por defecto: usuario `root`, sin contraseña).
5. Abrir **`http://localhost/yoapoint_api/`** → redirige al inicio de sesión.

> El CSS de Tailwind ya está compilado en `public/assets/css/app.css`. Solo si se editan las vistas: `npm install` y `npm run build`.

## Usuarios de prueba
| Rol | Correo | Contraseña |
|---|---|---|
| ADMIN (puede eliminar) | admin@yoapoint.pe | Admin123 |
| VENDEDOR | smedina@yoapoint.pe | Vendedor123 |
| ALMACEN | eparedes@yoapoint.pe | Almacen123 |

## Arquitectura MVC
```
public/index.php          Punto de entrada (front controller)
routes/web.php            Rutas de las vistas (login, dashboard, productos, pedidos, clientes)
routes/api.php            Rutas de la API REST (/api/...)
app/Controllers/Web/      Controladores de las vistas (sesión, validación, redirecciones)
app/Controllers/          Controladores de la API (JSON)
app/Models/               Modelos: consultas SQL con PDO preparado
app/Views/                Vistas PHP + Tailwind (layouts, auth, dashboard, productos, pedidos, clientes)
core/                     Router, Request, Response, Validator, View, Auth (sesión y CSRF)
config/                   Conexión PDO y lectura de .env
database/yoapoint.sql     Script SQL (7 tablas, índices, procedimientos, vista, datos)
postman/                  Colección de Postman (80 pruebas de la API)
```

## Funcionalidad demostrada: CRUD de productos
Vista (formulario) → `routes/web.php` → `ProductoWebController` → `Producto` (modelo) → tabla `productos` → redirección + mensaje → Vista (listado).

## Seguridad
- Sesión PHP (cookie httponly, id regenerado al iniciar sesión) y acceso restringido a las vistas internas.
- Token CSRF en todos los formularios POST; escape de HTML en las vistas (XSS).
- Consultas con sentencias preparadas; claves nunca se muestran; errores internos solo en `storage/logs`.
- Credenciales de la BD en `.env` (no se sube al repositorio).

## API (Postman)
Importar `postman/YoaPoint_API.postman_collection.json` (variable `base_url` = `http://localhost/yoapoint_api`). Ejemplos: `GET /api/productos`, `POST /api/productos`.
