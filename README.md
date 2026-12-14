🥖 Sistema Web - Panadería Marisol

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
<img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
</p>

<p align="center">
Sistema web para la gestión integral de la Panadería Marisol, ubicada en Espinar - Cusco.
</p>

📌 Acerca del proyecto

Sistema desarrollado con Laravel para facilitar la gestión de una panadería, permitiendo administrar productos, inventario, pedidos y ventas.

📋 Requisitos previos
Git
WampServer (PHP y MySQL)
PHP 8.2 o superior
Composer
Node.js y NPM
Navegador web
🚀 Instalación y ejecución

1. Clonar el repositorio

bash
git clone https://github.com/marlenymar02-a11/SistemaWebPanaderia.git


2. Ingresar a la carpeta

bash
cd SistemaWebPanaderia


3. Instalar dependencias

bash
composer install


4. Configurar el archivo de entorno

bash
copy .env.example .env


Generar la clave de Laravel:

bash
php artisan key:generate


5. Configurar la base de datos

Iniciar WampServer.
Abrir phpMyAdmin: http://localhost/phpmyadmin
Crear una base de datos llamada panaderia.
Importar el archivo panaderia.sql.

Configurar el archivo .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=panaderia
DB_USERNAME=root
DB_PASSWORD=


6. Instalar dependencias de frontend

bash
npm install
npm run build


7. Ejecutar el sistema

bash
php artisan serve


Abrir en el navegador:

http://127.0.0.1:8000/catalogo

🔐 Credenciales de acceso

Administrador

Correo: admin@panaderia.com
Contraseña: Admin12345

Cliente

Correo: kaylaconza@gmail.com
Contraseña: Kayla12345
🛠️ Tecnologías utilizadas
HTML, CSS, JavaScript y Blade.
PHP y Laravel 12.
MySQL.
WampServer.
Composer y NPM.
👩‍💻 Autora

Marleny

GitHub: @marlenymar02-a11

📂 Repositorio

[ SistemaWebPanaderia - Git
