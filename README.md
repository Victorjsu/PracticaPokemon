# 🎴 PokéPortal

![Estado](https://img.shields.io/badge/estado-en%20desarrollo-blue)

[![Comprobar PHP](https://github.com/Victorjsu/PracticaPokemon/actions/workflows/ci.yml/badge.svg)](https://github.com/Victorjsu/PracticaPokemon/actions/workflows/ci.yml)

## 📌 Descripción

PokéPortal es una aplicación web inspirada en el universo Pokémon, desarrollada como proyecto académico para practicar el desarrollo de aplicaciones web del lado del servidor.

La plataforma permitirá a los usuarios registrarse, iniciar sesión y crear, consultar, modificar y eliminar sus propias cartas Pokémon. También contará con una sección de noticias para mantenerse informado sobre las novedades de la plataforma.

Además, dispondrá de un panel de administración desde el que se podrán gestionar los usuarios, bloquear cuentas, supervisar las cartas publicadas y administrar las noticias.

El objetivo es desarrollar una aplicación web dinámica que integre gestión de usuarios, operaciones CRUD, bases de datos y control de acceso mediante roles.

## 🛠️ Tecnologías

- HTML5
- CSS3
- PHP
- MySQL
- Git y GitHub

# 🚀 Instalación y puesta en marcha

Para instalar y ejecutar PokéPortal en un equipo local, es necesario disponer de XAMPP, que incluye Apache, MariaDB/MySQL y PHP. También necesitaremos un navegador web para acceder a la aplicación.

## 1. Requisitos previos

Antes de comenzar, debemos disponer de:

- **XAMPP:** entorno de desarrollo que incluye Apache, PHP y MySQL/MariaDB.
- **Navegador web:** Google Chrome, Firefox, Edge, etc.
- **Git:** necesario si queremos clonar el repositorio directamente desde GitHub.
- **Visual Studio Code (opcional):** recomendado para consultar y modificar el código fuente.

## 2. Instalación de XAMPP

1. Acceder a la página oficial de Apache Friends: https://www.apachefriends.org/
2. Descargar la versión de XAMPP compatible con nuestro sistema operativo.
3. Ejecutar el instalador descargado.
4. Durante la instalación, asegurarse de incluir los componentes Apache, MySQL y PHP.
5. Seleccionar la carpeta de instalación. Por defecto, en Windows suele ser `C:\xampp`.
6. Finalizar la instalación.

Una vez instalado, tendremos una carpeta llamada `xampp`, que contiene diferentes directorios y herramientas necesarias para ejecutar nuestra aplicación.

## 3. Preparación del proyecto

Para que Apache pueda ejecutar PokéPortal, debemos colocar los archivos del proyecto dentro de la carpeta `htdocs`.

1. Acceder a la carpeta donde se ha instalado XAMPP.
2. Entrar en la carpeta `htdocs`.

   Ruta habitual: `C:\xampp\htdocs`

3. Descargar o clonar el repositorio de PokéPortal.
4. Copiar la carpeta del proyecto dentro de `htdocs`.

La estructura quedaría de la siguiente manera:

```text
C:\xampp\htdocs\
│
└── PokéPortal\
    ├── admin\
    ├── user\
    ├── includes\
    ├── css\
    ├── img\
    ├── sql\
    ├── .github\
    ├── index.php
    └── ...
```

Es importante mantener la estructura original de carpetas para que las rutas y los archivos del proyecto funcionen correctamente.

## 4. Iniciar los servicios de XAMPP

1. Abrir el **XAMPP Control Panel**.
2. Localizar el servicio Apache y pulsar el botón `Start`.
3. Localizar el servicio MySQL y pulsar también `Start`.
4. Comprobar que ambos servicios aparecen iniciados correctamente.

Apache se encarga de ejecutar los archivos PHP y MySQL permite almacenar y consultar la información de la aplicación.

## 5. Crear e importar la base de datos

Para que PokéPortal pueda almacenar usuarios, cartas y noticias, debemos configurar su base de datos.

1. Abrir el navegador web.
2. Acceder a `http://localhost/phpmyadmin/`.
3. Entrar en la sección de bases de datos.
4. Crear una nueva base de datos con el nombre configurado para el proyecto.
5. Seleccionar la base de datos creada.
6. Entrar en la pestaña **Importar**.
7. Pulsar en **Seleccionar archivo** y elegir el archivo `pokemon.sql`, situado en la carpeta `sql` del proyecto.
8. Pulsar en **Importar** o **Continuar**, según la versión de phpMyAdmin.
9. Comprobar que las tablas se han creado correctamente.

## 6. Configurar la conexión a la base de datos

PokéPortal necesita los datos de conexión para comunicarse con MySQL.

1. Acceder a la carpeta `includes`.
2. Localizar el archivo `config.example.php`.
3. Crear una copia de este archivo con el nombre `config.php`.
4. Abrir `config.php` y revisar los datos de conexión:
   - Servidor de la base de datos.
   - Nombre de usuario.
   - Contraseña.
   - Nombre de la base de datos.
5. Introducir los datos correspondientes a la instalación local de XAMPP.

No se debe subir el archivo `config.php` con credenciales privadas al repositorio de GitHub.

## 7. Ejecutar PokéPortal

Una vez completados los pasos anteriores:

1. Comprobar que Apache y MySQL siguen iniciados en XAMPP.
2. Abrir el navegador.
3. Introducir la siguiente dirección:

   `http://localhost/PokéPortal/`

4. Se mostrará la página principal de PokéPortal.
5. Desde aquí podremos acceder al registro, iniciar sesión y utilizar las funcionalidades disponibles.

## 8. Resolución de problemas habituales

**Apache no se inicia:**
- Comprobar si otro programa está utilizando el puerto 80 o 443.
- Revisar la configuración de Apache.

**MySQL no se inicia:**
- Comprobar si existe otro servicio MySQL utilizando el mismo puerto.
- Revisar el estado del servicio desde XAMPP.

**No se puede conectar con la base de datos:**
- Comprobar que MySQL está iniciado.
- Revisar el nombre de la base de datos.
- Comprobar el usuario y la contraseña configurados en `config.php`.

**No se encuentra la página:**
- Comprobar que la carpeta del proyecto está dentro de `htdocs`.
- Revisar que la dirección introducida en el navegador coincide con el nombre de la carpeta.
- Verificar que Apache está iniciado.

## 📂 Estructura del proyecto

La estructura definitiva de carpetas se documentará a medida que avance el desarrollo.

## 📋 Estado del proyecto

PokéPortal se encuentra actualmente en desarrollo. Las funcionalidades se implementarán progresivamente a lo largo de los cuatro sprints establecidos para la práctica.

## 👨‍💻 Autor

Víctor Josue Cedeño Vargas