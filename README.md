# 📚 MyBook — Mi biblioteca personal

> **Especificación de requisitos, criterios de aceptación y condiciones de entrega.**

| Módulo | Modalidad | Tecnologías |
| :--- | :--- | :--- |
| Desarrollo Web en Entorno Servidor (DWES) | Grupos del proyecto intermodular | `PHP` · `POO` · `MVC` · `PDO` · `MySQL` · `Sesiones` · `Pico.css` |

---

## 🎯 Objetivo

Diseñar y desarrollar una aplicación web multiusuario que permita gestionar una biblioteca personal, aplicando una arquitectura **MVC** clara y un acceso a datos seguro mediante **PDO**.

---

## 📂 Estructura del Proyecto

```text
mybook/
├── public/
│   └── index.php                 # Punto de entrada único (Front Controller)
├── modelo/
│   ├── UsuarioModel.php          # Gestión de datos y autenticación de usuarios
│   └── LibroModel.php            # Operaciones CRUD de la colección de libros
├── controlador/
│   ├── BibliotecaController.php  # Lógica de negocio y coordinación vista-modelo (libros)
│   └── UsuarioController.php     # Lógica de autenticación (registro, login, logout)
├── vista/
│   ├── registroView.php          # Formulario de alta de nuevos usuarios
│   ├── loginView.php             # Formulario de inicio de sesión
│   └── bibliotecaView.php        # Panel principal de gestión de libros con estadísticas
├── config.php                    # Parámetros de configuración y conexión PDO
├── database.sql                  # Script de creación de la base de datos y tablas
└── README.md                     # Documentación del proyecto
```

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP orientado a objetos (POO) bajo patrón Modelo-Vista-Controlador (MVC).
* **Base de Datos:** MySQL gestionada con la capa de abstracción **PDO** (consultas preparadas para prevenir inyección SQL).
* **Gestión de Estado:** Sesiones nativas de PHP (`$_SESSION`) para el control de acceso multiusuario.
* **Frontend:** HTML5 semántico estilizado con [**Pico.css**](https://picocss.com/) para una interfaz limpia y adaptable (*responsive*).

---

## ⚙️ Instalación y Despliegue

1. **Clonar o descargar el repositorio** en el directorio raíz de tu servidor web (`htdocs`, `www`, etc.):
   ```bash
   git clone <url-del-repositorio> mybook
   ```

2. **Importar la base de datos:**
   * Abre tu gestor de base de datos (phpMyAdmin, DBeaver o consola MySQL).
   * Ejecuta el contenido del archivo `database.sql` para crear el esquema y las tablas necesarias.
   * El script crea la base de datos `mybook_clase` con dos tablas: `usuarios` y `libros` (relación 1:N con clave foránea y `ON DELETE CASCADE`).

3. **Configurar la conexión:**
   * Edita el archivo `config.php` y ajusta las credenciales de tu entorno local:
   ```php
   const DB_DSN  = 'mysql:host=db;dbname=mybook_clase;charset=utf8mb4';
   const DB_USER = 'root';
   const DB_PASS = 'root';
   ```
   * En entorno local (XAMPP, MAMP, etc.) suele ser `host=localhost` o `host=127.0.0.1`, usuario `root` y contraseña vacía o `root`.

4. **Iniciar la aplicación:**
   * Accede desde el navegador a `http://localhost/mybook/public/` (o configura el *DocumentRoot* de tu servidor apuntando a la carpeta `public/`).
   * La URL de inicio es **`/public/index.php`** (o simplemente `/public/` si el servidor está configurado correctamente).

---

## ✨ Funcionalidades Principales

* **Autenticación y Seguridad:**
  * Registro de nuevos usuarios con almacenamiento seguro de contraseñas (`password_hash` / `password_verify`).
  * Inicio y cierre de sesión con protección de rutas privadas.
  * Regeneración de ID de sesión al hacer login (`session_regenerate_id`) para prevenir fijación de sesión.
  * Destrucción completa de sesión al hacer logout.

* **Gestión de Biblioteca Personal (Multiusuario):**
  * Cada usuario visualiza y administra exclusivamente su propia colección de libros (aislamiento por `usuario_id` en sesión).
  * **Listado** de libros registrados (título, autor, estado de lectura).
  * **Alta** de nuevos ejemplares en la colección personal.
  * **Actualización** del estado de lectura (leído/pendiente).
  * **Baja** de libros existentes.
  * **Estadísticas en tiempo real:** total de libros, leídos, pendientes y porcentaje de progreso con barra visual.

---

## ✅ Criterios de Aceptación y Condiciones de Entrega

- [x] Separación estricta de responsabilidades según la arquitectura **MVC**.
- [x] Uso exclusivo de **PDO** con sentencias preparadas (`prepare` / `execute`) para todas las consultas SQL.
- [x] Aislamiento de datos entre usuarios garantizado mediante el uso de variables de sesión (`usuario_id`).
- [x] Estructura de directorios idéntica a la especificada en el proyecto.
- [x] Código comentado, limpio y siguiendo buenas prácticas de **POO** (tipado estricto, namespaces, inyección de dependencias).
- [x] Archivo `database.sql` funcional y actualizado.
- [x] Controlador auxiliar `UsuarioController.php` justificado (separación de autenticación y gestión de libros).

---

## 🖼️ Capturas de Pantalla

### 1. Registro de usuario
![Registro](imagenes/image.png)

### 2. Login
![Login](imagenes/image-1.png)

### 3. Biblioteca con varios libros y estadísticas visibles
![Biblioteca con libros](imagenes/image-2.png)

### 4. Usuario diferente (aislamiento de datos)
![Usuario diferente](imagenes/image-3.png)

---

## 👥 Autores

* **Grupo del proyecto intermodular — DWES**
  * Francisco Javier Córdoba Rubio
  * Alejandro Durillo Vargas
  * Javier Hons Barroso