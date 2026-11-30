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
│   └── BibliotecaController.php  # Lógica de negocio y coordinación vista-modelo
├── vista/
│   ├── registroView.php          # Formulario de alta de nuevos usuarios
│   ├── loginView.php             # Formulario de inicio de sesión
│   └── bibliotecaView.php        # Panel principal de gestión de libros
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
3. **Configurar la conexión:**
   * Edita el archivo `config.php` y ajusta las credenciales de tu entorno local (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. **Iniciar la aplicación:**
   * Accede desde el navegador a `http://localhost/mybook/public/` (o configura el *DocumentRoot* de tu servidor apuntando a la carpeta `public/`).

---

## ✨ Funcionalidades Principales

* **Autenticación y Seguridad:**
  * Registro de nuevos usuarios con almacenamiento seguro de contraseñas (`password_hash` / `password_verify`).
  * Inicio y cierre de sesión con protección de rutas privadas.
* **Gestión de Biblioteca Personal (Multiusuario):**
  * Cada usuario visualiza y administra exclusivamente su propia colección de libros.
  * **Listado** de libros registrados (título, autor, estado de lectura, etc.).
  * **Alta** de nuevos ejemplares en la colección personal.
  * **Actualización / Baja** de libros existentes.

---

## ✅ Criterios de Aceptación y Condiciones de Entrega

- [ ] Separación estricta de responsabilidades según la arquitectura **MVC**.
- [ ] Uso exclusivo de **PDO** con sentencias preparadas (`prepare` / `execute`) para todas las consultas SQL.
- [ ] Aislamiento de datos entre usuarios garantizado mediante el uso de variables de sesión.
- [ ] Estructura de directorios idéntica a la especificada en el proyecto.
- [ ] Código comentado, limpio y siguiendo buenas prácticas de **POO**.
- [ ] Archivo `database.sql` funcional y actualizado.

---

## 👥 Autores

* **Grupo del proyecto intermodular — DWES**
  * Francisco javier Córdoba Rubio
  * Alejandro Durillo Vargas
  * Javier Hons Barroso