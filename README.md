🥖 Sistema Web - Panadería Marisol

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<p align="center">
Sistema web para la gestión integral de la Panadería Marisol, ubicada en Espinar - Cusco.
</p>

<p align="center">
Administración de productos, inventario, pedidos, ventas y reportes.
</p>

Acerca del proyecto

El Sistema Web de la Panadería Marisol es una aplicación desarrollada con Laravel que permite optimizar y facilitar la gestión de las actividades comerciales de una panadería.

El sistema busca mejorar el control de productos, el registro de ventas, la administración de pedidos y el seguimiento del inventario.

Características principales
Gestión de productos: Registro, edición y control de stock de panes, pasteles e insumos.
Control de ventas: Registro de ventas diarias y generación de comprobantes.
Gestión de pedidos: Administración y seguimiento de pedidos personalizados y entregas.
Control de inventario: Administración de existencias de productos e insumos.
Reportes: Generación y exportación de reportes en PDF y Excel.
Usuarios: Acceso diferenciado para administrador y clientes.
Requisitos previos

Antes de instalar el proyecto, debes contar con los siguientes programas:

Git
WampServer
PHP 8.2 o superior.
Composer
Node.js y NPM
Visual Studio Code (recomendado).
Navegador web actualizado.
Instalación y ejecución

Sigue los siguientes pasos para descargar y ejecutar el proyecto en tu computadora.

1. Descargar el repositorio

Clonar el repositorio desde GitHub:

bash
git clone https://github.com/marlenymar02-a11/SistemaWebPanaderia.git


Ingresar a la carpeta del proyecto:

bash
cd SistemaWebPanaderia

2. Instalar dependencias

Ejecutar el siguiente comando para instalar las dependencias de Laravel:

bash
composer install

3. Configurar el archivo de entorno

Crear una copia del archivo .env.example:

bash
copy .env.example .env


Generar la clave de seguridad de Laravel:

bash
php artisan key:generate

4. Configurar la base de datos
Iniciar WampServer.
Verificar que Apache y MySQL estén activos.
Ingresar a phpMyAdmin: http://localhost/phpmyadmin
Crear una base de datos con el nombre panaderia.
Seleccionar la base de datos creada.
Importar el archivo panaderia.sql que se encuentra en el repositorio.

Configurar la conexión en el archivo .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=panaderia
DB_USERNAME=root
DB_PASSWORD=


Nota: Configurar el usuario y contraseña según tu instalación de MySQL.

5. Instalar dependencias de frontend

Ejecutar:

bash
npm install


Compilar los archivos del proyecto:

bash
npm run build

6. Ejecutar el sistema

Iniciar el servidor de Laravel:

bash
php artisan serve


Abrir el navegador e ingresar a:

http://127.0.0.1:8000/catalogo

¡Listo! El sistema web de la Panadería Marisol estará disponible para su utilización.

Credenciales de acceso (Prueba)
Administrador
Correo: admin@panaderia.com
Contraseña: Admin12345
Cliente
Correo: kaylaconza@gmail.com
Contraseña: Kayla12345

Tecnologías utilizadas
Frontend: HTML, CSS, JavaScript y Blade.
Backend: PHP y Laravel.
Base de datos: MySQL.
Servidor local: WampServer.
Dependencias: Composer y NPM.
Aprendizaje de Laravel

Para conocer más sobre Laravel, puedes consultar los siguientes recursos:

Documentación oficial de Laravel.
Laravel Bootcamp.
Laracasts.
Autora

Marleny

GitHub: @marlenymar02-a11

Repositorio del proyecto

https://github.com/marlenymar02-a11/SistemaWebPanaderia

Licencia

Proyecto desarrollado con fines académicos y de gestión para la Panadería Marisol.
