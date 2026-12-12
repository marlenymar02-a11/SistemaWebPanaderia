# 🥖 Sistema Web - Panadería Marisol

Sistema web para la gestión integral de la Panadería Marisol en Espinar - Cusco. Permite administrar productos, controlar inventario, gestionar pedidos y registrar ventas diarias.

## ✨ Características principales
* Gestión de productos: Registro, edición y control de stock de panes, pasteles e insumos.
* Control de ventas: Registro rápido de ventas diarias y generación de comprobantes.
* Gestión de pedidos: Seguimiento de pedidos personalizados y entregas.
* Reportes: Exportación en pdf y excel
## 📋 Requisitos previos
Antes de ejecutar este proyecto en tu computadora, asegúrate de contar con:
* [Git](https://git-scm.com) instalado.
* Un entorno de servidor local como **WampServer** (con PHP y MySQL).
* [Composer](https://getcomposer.org) instalado (para gestionar dependencias de Laravel).
* Un navegador web actualizado.

## 🚀 Cómo descargar y usar este repositorio

1. Clona el repositorio abriendo tu terminal y ejecutando:
   ```bash
   git clone https://github.com
   ```

2. Ingresa a la carpeta del proyecto:
   ```bash
   cd SistemaWebPanaderia
   ```

3. Configura la base de datos:
   * Inicia WampServer (asegúrate de que Apache y MySQL estén activos).
   * Abre `phpMyAdmin` en tu navegador (`http://localhost/phpmyadmin`).
   * Crea una base de datos llamada `panaderia` e importa el archivo `panaderia.sql` incluido en el proyecto.
   * Verifica que el archivo `.env` tenga configurado el nombre de la base de datos (`DB_DATABASE=panaderia`).

4. Ejecuta el sistema:
   * Coloca la carpeta del proyecto dentro del directorio público de tu servidor (por ejemplo, `C:\wamp64\www\`).
   * Abre el proyecto en Visual Studio Code.
   * Abre la terminal integrada de VS Code y ejecuta el servidor de Laravel:
     ```bash
     php artisan serve
     ```
   * Abre tu navegador y entra a: `http://127.0.0.1:8000/catalogo`

## 🔐 Credenciales de acceso (Prueba)

* Administrador:
  * Correo:admin@panaderia.com
  * Contraseña: Admin12345

* Cliente:
  * Correo: kaylaconza@gmail.com
  * Contraseña: Kayla12345

## 🛠️ Tecnologías utilizadas
* Frontend: HTML, CSS, JavaScript, Blade
* Backend: PHP (Framework Laravel)
* Base de datos: MySQL

## ✒️ Autors
* Marleny - [marlenymar02-a11](https://github.com)
