# Sistema de Gestión de Archivos en PHP

El Sistema de Gestión de Archivos es una aplicación web desarrollada en PHP utilizando Programación Orientada a Objetos (POO). Donde permite a los usuarios subir, visualizar, descargar y eliminar archivos de forma segura desde una interfaz web.

El sistema admite archivos en formato PDF, JPG y PNG. Además, implementa medidas de seguridad para proteger el servidor frente a ataques relacionados con la carga de archivos.

---

# Requisitos

Para ejecutar el proyecto se requiere:

- XAMPP (Apache y PHP)
- Visual Studio Code 
- Navegador web

---

# Instrucciones de uso

1. Copiar la carpeta gestionarchivos dentro de htdocs de XAMPP.

2. Iniciar los servicios Apache desde el Panel de Control de XAMPP.

3. Abrir el navegador y acceder a:
http://localhost/gestionarchivos


4. Seleccionar un archivo mediante el botón **Seleccionar archivo**.

5. Presionar el botón **Subir Archivo**.

6. El archivo aparecerá en la tabla mostrando:

- Nombre del archivo.
- Tamaño.
- Fecha y hora de subida.

7. Desde la tabla es posible:

- Descargar el archivo.
- Eliminar el archivo.

---

# Explicación de la clase utilizada

El proyecto utiliza la clase **GestorArchivos**, desarrollada siguiendo el paradigma de Programación Orientada a Objetos. La clase centraliza toda la lógica relacionada con la administración de archivos.

### Atributos principales

**$directorio:** almacena la ruta de la carpeta donde se guardan los archivos.
**$registro:** almacena la ubicación del archivo `registro.json`.
**$extensionesPermitidas:** contiene las extensiones permitidas.
**$mimesPermitidos:** contiene los tipos MIME válidos.
**$tamanoMaximo:** define el tamaño máximo permitido para cada archivo.

### Métodos implementados

**subir($archivo)**

- Valida el archivo.
- Comprueba el tamaño.
- Verifica la extensión.
- Verifica el tipo MIME.
- Renombra el archivo con un identificador único.
- Guarda la información del archivo en `registro.json`.

**listar()**

-Lee la información almacenada en `registro.json`.
-Devuelve la lista de archivos registrados.

**eliminar($nombreArchivo)**

-Elimina el archivo físico.
-Elimina su registro del archivo `registro.json`.
-Valida el nombre mediante `basename()` para evitar ataques de Path Traversal.

**getDirectorio()**

Devuelve la ruta donde se almacenan los archivos.

---

# Medidas de seguridad aplicadas

Las medidas de seguridad que tiene el proyecto son las siguientes:

### Validación de extensiones

Solo se permiten archivos con las siguientes extensiones:

PDF
JPG
PNG

---

### Validación del tipo MIME

Antes de guardar un archivo se verifica su tipo MIME utilizando la función `finfo_file()`, evitando que archivos con extensiones falsas sean aceptados.

---

### Límite de tamaño en archivos

El sistema restringe el tamaño máximo permitido para la carga de archivos a 5 MB, evitando el almacenamiento de archivos grandes.

---

### Renombrado automático

Cada archivo se almacena utilizando un nombre único generado con `uniqid()`, evitando conflictos por archivos con el mismo nombre y dificultando el acceso directo a los archivos almacenados.

---

### Protección contra Path Traversal

Para impedir accesos a rutas no autorizadas, el sistema utiliza la función `basename()` antes de descargar o eliminar archivos.

---

### Protección mediante `.htaccess`

La carpeta `uploads` incluye un archivo `.htaccess` que:

Impide la ejecución de archivos PHP dentro de la carpeta.
Desactiva el listado automático del contenido del directorio.

---

### Registro de archivos

La información de cada archivo (nombre original, nombre almacenado, tamaño y fecha de subida) se guarda en el archivo `registro.json`, permitiendo mostrar correctamente los datos sin depender de la fecha de modificación del archivo.

---

# Tecnologías utilizadas

- PHP
- HTML
- CSS
- Programación Orientada a Objetos (POO)
- XAMPP
- Visual Studio Code

---
