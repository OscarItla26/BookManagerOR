
# 📚 BookManager
### Sistema de Gestión de Librería

BookManager es una aplicación web desarrollada en PHP y MySQL para administrar la información de una librería, permitiendo gestionar tiendas y títulos mediante operaciones CRUD.

## 🎯 Objetivo del proyecto

Desarrollar un sistema de gestión de librería aplicando los principios de la Programación Orientada a Objetos (POO), conexión a bases de datos mediante PDO y buenas prácticas de seguridad en aplicaciones web.

## 🛠️ Tecnologías utilizadas

- PHP 8.3
- MySQL
- PDO (PHP Data Objects)
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Laragon
- Git y GitHub

## ✨ Funcionalidades principales

### Dashboard
- Panel principal con resumen de información.
- Contadores de tiendas, títulos y publicadores.
- Visualización de títulos registrados.

### Gestión de tiendas
- Registrar nuevas tiendas.
- Consultar tiendas existentes.
- Editar información de tiendas.
- Eliminar tiendas.

### Gestión de títulos
- Registrar títulos.
- Consultar títulos y sus publicadores.
- Editar información de títulos.
- Eliminar títulos.
- Consultar precios y datos editoriales.

## 🏗️ Arquitectura del proyecto

El proyecto está organizado utilizando una estructura modular basada en Programación Orientada a Objetos.

```text
bookmanager/
│
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       └── app.js
│
├── config/
│   ├── Database.php
│   └── database.local.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── security.php
│
├── models/
│   ├── Tienda.php
│   └── Titulo.php
│
├── views/
│   ├── tiendas/
│   │   ├── index.php
│   │   ├── crear.php
│   │   ├── editar.php
│   │   └── eliminar.php
│   │
│   └── titulos/
│       ├── index.php
│       ├── crear.php
│       ├── editar.php
│       └── eliminar.php
│
├── index.php
├── .gitignore
└── README.md
```

## 🧩 Programación Orientada a Objetos

Se implementaron clases para separar las responsabilidades del sistema:

- **Database:** administra la conexión con MySQL mediante PDO.
- **Tienda:** contiene las operaciones relacionadas con las tiendas.
- **Titulo:** administra las operaciones relacionadas con los títulos y sus publicadores.

Los modelos utilizan propiedades privadas, constructores y métodos para encapsular el acceso a los datos.

## 🔐 Seguridad

El sistema implementa:

- Conexiones mediante PDO.
- Consultas preparadas para reducir riesgos de inyección SQL.
- Validación de datos recibidos mediante formularios.
- Protección CSRF mediante tokens de sesión.
- Escape de contenido HTML con `htmlspecialchars()`.
- Operaciones de eliminación mediante solicitudes POST.

## 💻 Instalación y ejecución local

### Requisitos

- Laragon.
- PHP 8.3 o superior.
- MySQL.
- Navegador web.

### Pasos

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/OscarItla26/BookManagerOR.git
   ```

2. Colocar la carpeta del proyecto dentro del directorio `www` de Laragon.

3. Crear una base de datos llamada `bookmanager`.

4. Importar el archivo SQL proporcionado para crear las tablas y cargar los datos iniciales.

5. Configurar la conexión local en `config/database.local.php`:

   ```php
   <?php

   return [
       'host' => '127.0.0.1',
       'database' => 'bookmanager',
       'username' => 'root',
       'password' => ''
   ];
   ```

6. Iniciar Apache y MySQL desde Laragon.

7. Abrir el navegador en:

   http://localhost/bookmanager/

## 🗄️ Base de datos

La aplicación utiliza una base de datos MySQL llamada `bookmanager`, que contiene las tablas necesarias para gestionar tiendas, títulos, publicadores y demás información relacionada con el sistema de librería.

## 👨‍💻 Autor

**Oscar Rojas**

Instituto Tecnológico de las Américas (ITLA)

Programa: Desarrollo de Software

Proyecto académico: Sistema de Gestión de Librería BookManager

## 📂 Repositorio

[BookManagerOR - GitHub](https://github.com/OscarItla26/BookManagerOR)

---

© 2026 BookManager. Sistema de Gestión de Librería.
