============================================================
                     GAMING BOOLE
          Página web de publicaciones para gamers
============================================================

Descripción:
-------------
Gaming Boole es una página web para la comunidad gamer donde los usuarios pueden:
- Registrarse e iniciar sesión
- Crear y ver publicaciones con texto e imágenes
- Editar su perfil
- Disfrutar de la página incluso en modo offline (PWA)

Tecnologías:
-------------
- HTML5, CSS3, JavaScript
- PHP 8 y MySQL / MariaDB
- PWA: manifest.json y service worker

Características principales:
-----------------------------
1. Registro y Login seguro con PHP y contraseñas encriptadas
2. Perfil de usuario editable
3. Crear publicaciones con título, contenido y opción de imagen
4. Listado de publicaciones en tarjetas modernas con efecto hover
5. Diseño gamer en tonos negro/blanco y neón azul/cian
6. Interactividad con animaciones JS
7. Funciona offline gracias a PWA (service worker y manifest.json)

Estructura de carpetas:
-----------------------
Boole/
├─ index.php                -> Página principal con listado de posts
├─ posts.php                -> Crear y ver publicaciones
├─ profile.php              -> Perfil editable
├─ login.php                -> Login de usuario
├─ register.php             -> Registro de usuario
├─ logout.php               -> Cerrar sesión
├─ auth.php                 -> Autenticación avanzada
├─ includes/
│   ├─ header.php           -> Cabecera y menú
│   └─ footer.php           -> Pie de página
├─ assets/
│   ├─ css/
│   │    └─ styles.css      -> Estilos modernos
│   ├─ js/
│   │    └─ app.js          -> Animaciones e interactividad
│   ├─ images/
│   │    ├─ logo-400x400.png
│   │    ├─ faccion-32x32.png
│   │    ├─ icon-192x192.png
│   │    └─ icon-512x512.png
│   ├─ sw.js                 -> Service Worker para offline
│   └─ manifest.json         -> Configuración PWA
└─ config/
    └─ db.php                -> Conexión a la base de datos

Base de datos:
---------------
- Nombre: `gaming_boole`
- Tabla `users`: id, username, password
- Tabla `posts`: id, user_id, title, content, image, created_at

Usuario de prueba:
------------------
- Usuario: user
- Contraseña: test123

Instrucciones de instalación:
-----------------------------
1. Copiar la carpeta `Boole` a tu servidor local (XAMPP, WAMP, etc.)
2. Importar la base de datos `gaming_boole.sql` en phpMyAdmin
3. Configurar `config/db.php` con tus credenciales de MySQL
4. Abrir el proyecto en el navegador: http://localhost/Boole
5. Puedes iniciar sesión con el usuario de prueba o crear uno