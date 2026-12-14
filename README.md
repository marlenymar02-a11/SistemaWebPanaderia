🥖 Sistema Web - Panadería Marisol

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<p align="center">
Sistema web para la gestión integral de la Panadería Marisol, ubicada en Espinar - Cusco.
</p>

📌 Acerca del proyecto

Sistema web desarrollado con Laravel para optimizar la gestión de la Panadería Marisol, facilitando la administración de productos, inventario, pedidos y ventas.

📋 Requisitos previos

Antes de ejecutar el proyecto, asegúrate de tener instalados los siguientes programas:

Herramienta	Versión
PHP	8.2 o superior
Laravel	12
MySQL	Compatible con Laravel
Composer	Última versión estable
Node.js y NPM	Versión compatible
WampServer	Entorno local
Git	Última versión
🚀 Instalación y ejecución
1. Clonar el repositorio

Abre la terminal (CMD o terminal de Visual Studio Code) y ejecuta:

bash
git clone https://github.com/marlenymar02-a11/SistemaWebPanaderia.git

2. Ingresar al proyecto
bash
cd SistemaWebPanaderia

3. Instalar dependencias de Laravel
bash
composer install

4. Configurar el entorno

Crear el archivo .env a partir del archivo de ejemplo:

bash
copy .env.example .env


Generar la clave de seguridad:

bash
php artisan key:generate

5. Configurar la base de datos
Iniciar WampServer.
Activar los servicios Apache y MySQL.
Ingresar a phpMyAdmin: http://localhost/phpmyadmin
Crear una base de datos llamada panaderia.
Seleccionar la base de datos.
Importar el archivo panaderia.sql incluido en el repositorio.

Configuración del archivo .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=panaderia
DB_USERNAME=root
DB_PASSWORD=

Nota: Configura el usuario y contraseña según tu instalación de MySQL.
6. Instalar dependencias de frontend

Instalar los paquetes de Node.js:

bash
npm install


Compilar los recursos del proyecto:

bash
npm run build

7. Ejecutar el servidor

Iniciar el servidor de desarrollo de Laravel:

bash
php artisan serve

8. Acceder al sistema

Abre tu navegador e ingresa a la siguiente dirección:

http://127.0.0.1:8000/catalogo

🔐 Credenciales de acceso (Prueba)
👨‍💼 Administrador
Campo	Credencial
Correo	admin@panaderia.com
Contraseña	Admin12345
👤 Cliente
Campo	Credencial
Correo	kaylaconza@gmail.com
Contraseña	Kayla12345
🛠️ Tecnologías utilizadas
Frontend: HTML, CSS, JavaScript y Blade.
Backend: PHP y Laravel 12.
Base de datos: MySQL.
Servidor local: WampServer.
Gestión de dependencias: Composer y NPM.
👩‍💻 Autora

Marleny

GitHub: @marlenymar02-a11

📂 Repositorio

https://github.com/marlenymar02-a11/SistemaWebPanaderia

📄 Licencia

Proyecto desarrollado con fines académicos y de gestión para la Panadería Marisol.
