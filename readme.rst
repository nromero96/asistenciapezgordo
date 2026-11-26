Asistencia Pez Gordo en XAMPP
============================

El proyecto usa PHP 8.2 o superior dentro de la serie 8. Desde la carpeta
del proyecto, ejecuta ``composer install`` para instalar las dependencias
fijadas en ``composer.lock``. Composer comprobará las extensiones de PHP
requeridas, entre ellas MySQLi y ZIP.

Copia ``.env.example`` a ``.env`` y completa los valores ``DB_*`` con
la conexión local. Si cambias la ubicación del proyecto, ajusta
``APP_URL``. Para publicar el sitio, configura ``APP_ENV = "production"``.
El entorno del servidor puede proporcionar estos valores directamente.

Inicia Apache y MySQL en XAMPP y abre
``http://localhost/asistencia-pezgordo/``. Apache usa ``mod_rewrite``
y ``.htaccess`` para las rutas y el bloqueo de archivos privados.

Sube ``.env.example`` a Git. Mantén el ``.env`` real, los archivos
con asistentes y las copias de la base fuera del repositorio. Las
migraciones SQL contienen cambios de estructura y datos iniciales.

Al actualizar otra instalación existente, aplica una vez
``application/migrations/asistencia_version.sql`` en su base de datos
antes de habilitar la página de asistencia. La columna nueva permite
detectar si otro operador cambió el registro desde que se cargó la lista.

Después aplica una vez ``application/migrations/eventos.sql``. La migración
agrupa los registros existentes en el evento «Asistencias anteriores».
Desde el menú Eventos, un administrador puede crear eventos y abrir la
lista de asistencia de cada uno.

Aplica luego ``application/migrations/eventos_fecha_ubicacion.sql`` para
guardar la fecha y la ubicación de los nuevos eventos. Los eventos
anteriores conservan ambos campos vacíos.

Aplica ``application/migrations/asistentes_estado.sql`` para convertir
los pendientes antiguos de ``0`` a ``no`` y limitar la asistencia a
``si`` y ``no`` en la base de datos.

La importación heredada de Excel requiere una sesión de administrador
y una tabla transaccional ``registro_demo`` con las columnas ``numero``
y ``estado``. La importación reemplaza las filas de esa tabla a partir
de las columnas A y B de cada hoja, omitiendo la fila de encabezados.

###################
What is CodeIgniter
###################

CodeIgniter is an Application Development Framework - a toolkit - for people
who build web sites using PHP. Its goal is to enable you to develop projects
much faster than you could if you were writing code from scratch, by providing
a rich set of libraries for commonly needed tasks, as well as a simple
interface and logical structure to access these libraries. CodeIgniter lets
you creatively focus on your project by minimizing the amount of code needed
for a given task.

*******************
Release Information
*******************

This repo contains in-development code for future releases. To download the
latest stable release please visit the `CodeIgniter Downloads
<https://codeigniter.com/download>`_ page.

**************************
Changelog and New Features
**************************

You can find a list of all changes for each release in the `user
guide change log <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/changelog.rst>`_.

*******************
Server Requirements
*******************

PHP version 5.6 or newer is recommended.

It should work on 5.3.7 as well, but we strongly advise you NOT to run
such old versions of PHP, because of potential security and performance
issues, as well as missing features.

************
Installation
************

Please see the `installation section <https://codeigniter.com/user_guide/installation/index.html>`_
of the CodeIgniter User Guide.

*******
License
*******

Please see the `license
agreement <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/license.rst>`_.

*********
Resources
*********

-  `User Guide <https://codeigniter.com/docs>`_
-  `Language File Translations <https://github.com/bcit-ci/codeigniter3-translations>`_
-  `Community Forums <http://forum.codeigniter.com/>`_
-  `Community Wiki <https://github.com/bcit-ci/CodeIgniter/wiki>`_
-  `Community Slack Channel <https://codeigniterchat.slack.com>`_

Report security issues to our `Security Panel <mailto:security@codeigniter.com>`_
or via our `page on HackerOne <https://hackerone.com/codeigniter>`_, thank you.

***************
Acknowledgement
***************

The CodeIgniter team would like to thank EllisLab, all the
contributors to the CodeIgniter project and you, the CodeIgniter user.
