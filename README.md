# TareasPendientes

Proyecto de DAW / Desarrollo Web: CRUD de tareas con PHP, MySQL y MVC.

## Descripción

TareasPendientes es una aplicación web que permite a los usuarios registrarse, iniciar sesión y gestionar sus tareas personales.  
Cada usuario solo puede ver y editar sus propias tareas.  

## Funcionalidades

- Registro y Login de usuarios
- Dashboard con lista de tareas
- Crear, editar y eliminar tareas
- Tareas asociadas a cada usuario (seguridad)
- Rutas absolutas y MVC organizado

## Tecnologías

- PHP 8.x
- MySQL
- HTML5 / CSS3 / JavaScript
- XAMPP para servidor local

## Estructura del proyecto

TareasPendientes/
├── app/
│ ├── config/ → Configuración de base de datos
│ ├── controllers/ → Controladores de Auth y Task
│ └── models/ → Modelos User y Task
├── public/ → Archivos visibles (index.php, dashboard.php)
├── README.md → Este archivo
└── .gitignore → Archivos a ignorar en GitHub

## Instalación

1. Clonar el repositorio:

```bash
git clone https://github.com/tu_usuario/TareasPendientes.git
Copiar en la carpeta de XAMPP htdocs:

C:\xampp\htdocs\TareasPendientes
Crear la base de datos en MySQL:

CREATE DATABASE tareaspendientes;
Importar la estructura de tablas desde el archivo .sql o crear manualmente users y tasks.

Configurar app/config/database.php con tus credenciales de MySQL.

Abrir el navegador:

http://localhost/TareasPendientes/public/index.php

## USO
Registrarse con un usuario nuevo
Crear, editar o eliminar tareas
Cada usuario ve solo sus tareas

Autor
[Emilio-ng]
