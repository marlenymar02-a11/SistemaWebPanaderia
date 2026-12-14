
# 🥖 Sistema Web - Panadería Marisol


<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
</p>

<p align="center">
  Sistema web para la gestión integral de la Panadería Marisol, ubicada en Espinar - Cusco.
</p>

---

## 📌 Acerca del proyecto

Sistema web desarrollado con Laravel para optimizar la gestión de la Panadería Marisol, facilitando la administración de productos, inventario, pedidos y ventas.

## 📋 Requisitos previos

- Git
- WampServer
- PHP 8.2 o superior
- Composer
- Node.js y NPM
- Visual Studio Code (recomendado)
- Navegador web

---

## 🚀 Instalación y ejecución

### 1. Clonar el repositorio

```bash
git clone https://github.com/marlenymar02-a11/SistemaWebPanaderia.git
```

### 2. Ingresar a la carpeta del proyecto

```bash
cd SistemaWebPanaderia
```

### 3. Instalar dependencias de Laravel

```bash
composer install
```

### 4. Configurar el archivo de entorno

```bash
copy .env.example .env
```

Generar la clave de Laravel:

```bash
php artisan key:generate
```

### 5. Configurar la base de datos

- Iniciar WampServer.
- Abrir phpMyAdmin
- Crear una base de datos llamada `panaderia`.
- Importar el archivo `panaderia.sql` incluido en el repositorio.

Configurar el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=panaderia
DB_USERNAME=root
DB_PASSWORD=
```

> **Nota:** Configurar el usuario y contraseña según tu instalación de MySQL.

### 6. Instalar dependencias de frontend

```bash
npm install
```

Compilar los archivos del proyecto:

```bash
npm run build
```

### 7. Ejecutar el sistema

```bash
php artisan serve
```

### 8. Acceder al sistema

Abrir el navegador e ingresar a:

http://127.0.0.1:8000/catalogo

---

## 🔐 Credenciales de acceso (Prueba)

### 👨‍💼 Administrador

- **Correo:** `admin@panaderia.com`
- **Contraseña:** `Admin12345`

### 👤 Cliente

- **Correo:** `kaylaconza@gmail.com`
- **Contraseña:** `Kayla12345`

### 🚚 Repartidor

- **Correo:** `kaylamarlenyct@gmail.com`
- **Contraseña:** `Marleny12345`

---

## 🛠️ Tecnologías utilizadas

- **Frontend:** HTML, CSS, JavaScript y Blade.
- **Backend:** PHP y Laravel 12.
- **Base de datos:** MySQL.
- **Servidor local:** WampServer.
- **Dependencias:** Composer y NPM.

---

## 👩‍💻 Autora

**Marleny**

GitHub: [@marlenymar02-a11](https://github.com/marlenymar02-a11)

## 📂 Repositorio

[ SistemaWebPanaderia - GitHub ](https://github.com/marlenymar02-a11/SistemaWebPanaderia)

---

## 📄 Licencia

Proyecto desarrollado con fines académicos y de gestión para la Panadería Marisol.
