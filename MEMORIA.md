# 📄 Memoria del Proyecto — MyBook (Mi biblioteca personal)

**Módulo:** Desarrollo Web en Entorno Servidor (DWES)  
**Modalidad:** Grupos del proyecto intermodular  
**Curso:** 2024/2025  
**Grupo:** FJA  

---

## 👥 Integrantes y Reparto de Tareas

| Integrante | Rol principal | Tareas realizadas |
| :--- | :--- | :--- |
| **Alejandro Durillo Vargas** | Coordinador / Backend (Modelo Usuario + Controlador Usuario) | Diseño de la base de datos, `UsuarioModel.php`, `UsuarioController.php`, `registroView.php`, `loginView.php`, configuración PDO, `config.php`, `database.sql`, coordinación del grupo, montaje del documento final (README + Memoria). |
| **Javier Hons Barroso** | Backend (Modelo Libro + Controlador Biblioteca) | `LibroModel.php` (CRUD completo + estadísticas), `BibliotecaController.php`, `bibliotecaView.php`, Front Controller (`public/index.php`), routing y protección de rutas, sesiones y aislamiento multiusuario. |
| **Francisco Javier Córdoba Rubio** | Testing / Frontend / QA | Pruebas funcionales (casos de uso,边界, seguridad), validación HTML5 + Pico.css, capturas de pantalla, reporte de bugs, redacción de la sección de pruebas y dificultades. |

> **Nota:** Aunque cada integrante tiene un foco principal, todo el código ha sido revisado y aprobado por los tres miembros del grupo (programación en parejas / revisión de código cruzada).

---

## 1. Relación Usuarios–Libros (Alejandro)

### 1.1 Diseño de la Base de Datos

La relación entre usuarios y libros es **1:N (uno a muchos)**: un usuario puede tener muchos libros, pero cada libro pertenece a un único usuario.

```sql
-- Tabla usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Tabla libros
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    leido BOOLEAN NOT NULL DEFAULT 0,
    CONSTRAINT fk_libros_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;
```

**Decisiones clave:**
- **Clave foránea `usuario_id`** en `libros` → garantiza integridad referencial.
- **`ON DELETE CASCADE`** → al borrar un usuario, se eliminan automáticamente sus libros (no quedan huérfanos).
- **`UNIQUE` en `email`** → evita duplicados en el registro.
- **`password VARCHAR(255)`** → longitud suficiente para hashes bcrypt/argon2 (`PASSWORD_DEFAULT`).

### 1.2 Implementación en el Modelo (`UsuarioModel.php`)

```php
namespace Modelo;

class UsuarioModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    // Busca usuario por email (para login y validación de unicidad en registro)
    public function obtenerPorEmail(string $email): ?array {
        $sql = "SELECT id, nombre, email, password FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Inserta nuevo usuario con password hasheado
    public function agregarUsuario(string $nombre, string $email, string $password): bool {
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':password', password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
        return $stmt->execute();
    }
}
```

- **Inyección de dependencias** (`PDO` en constructor) → facilita testing y desacoplamiento.
- **Consultas preparadas** en todo momento → prevención total de inyección SQL.
- **`password_hash()` / `password_verify()`** → almacenamiento seguro, coste configurable.

### 1.3 Controlador de Usuario (`UsuarioController.php`)

Separa **completamente** la lógica de autenticación del resto de la aplicación:

| Método | Responsabilidad |
| :--- | :--- |
| `registro()` | Validación servidor (nombre, email, password ≥ 8, coincidencia), comprobación unicidad email, flash messages (PRG pattern), redirección a login tras éxito. |
| `login()` | Validación credenciales, `password_verify()`, `session_regenerate_id(true)` (prevención fijación de sesión), establecimiento de `$_SESSION['usuario_id']` y `['nombre']`. |
| `logout()` | Limpieza completa de `$_SESSION`, borrado de cookie de sesión, `session_destroy()`, redirección a login. |

**Patrón PRG (Post-Redirect-Get)** usado en registro y login para evitar reenvíos de formulario al recargar.

---

## 2. Arquitectura MVC y Sesiones (Javier)

### 2.1 Justificación del Patrón MVC

El proyecto implementa una **separación estricta en tres capas**:

| Capa | Archivos | Responsabilidad |
| :--- | :--- | :--- |
| **Modelo** | `UsuarioModel.php`, `LibroModel.php` | Acceso a datos, lógica de negocio pura, sin conocimiento de HTTP ni vistas. |
| **Vista** | `registroView.php`, `loginView.php`, `bibliotecaView.php` | Presentación HTML, solo lectura de `$data` pasado por el controlador, escapado con `htmlspecialchars()`. |
| **Controlador** | `UsuarioController.php`, `BibliotecaController.php` | Coordinación: recibe petición HTTP, valida entrada, invoca modelo, prepara datos para vista, gestiona redirecciones y sesión. |

**Punto de entrada único (Front Controller):** `public/index.php`
- Inicializa sesión, conexión PDO, modelos y controladores.
- Enruta según `$_GET['accion']` a la acción correspondiente.
- Protege rutas privadas (`biblioteca`, `anadir`, `cambiarEstado`, `eliminar`) verificando `$_SESSION['usuario_id']`.

### 2.2 Justificación de `UsuarioController.php` (Archivo Auxiliar)

El enunciado (apartado 5.1) exige `BibliotecaController.php` pero **permite archivos auxiliares justificados**.

**Razones para separar `UsuarioController.php`:**

1. **Principio de Responsabilidad Única (SRP):**  
   `BibliotecaController` gestiona **libros** (CRUD + estadísticas). Mezclar autenticación (registro, login, logout, validación de contraseñas, flash messages) habría creado una clase "Dios" de >300 líneas, difícil de mantener y testear.

2. **Cohesión funcional:**  
   - `UsuarioController` → todo lo relacionado con **identidad y acceso** (auth).  
   - `BibliotecaController` → todo lo relacionado con **contenido del usuario** (libros).  
   Cambios en el flujo de login no tocan la lógica de libros y viceversa.

3. **Reutilización y escalabilidad:**  
   Si mañana se añade "recuperar contraseña", "editar perfil" o "OAuth", solo crece `UsuarioController`. La biblioteca permanece intacta.

4. **Testabilidad:**  
   Cada controlador se puede testear en aislamiento inyectando *mocks* de su modelo correspondiente (`UsuarioModel` vs `LibroModel`).

5. **Cumplimiento del enunciado:**  
   El apartado 5.1 dice *"se permite la creación de archivos auxiliares si se justifican"*. Esta separación **está justificada** por SRP, cohesión y mantenibilidad.

### 2.3 Gestión de Sesiones y Aislamiento Multiusuario

**Inicio de sesión (`UsuarioController::login`):**
```php
session_regenerate_id(true);           // Nueva ID, borra la antigua (anti-fijación)
$_SESSION['usuario_id'] = (int)$usuario['id'];
$_SESSION['nombre'] = $usuario['nombre'];
```

**Protección de rutas (`public/index.php`):**
```php
$accionesPrivadas = ['biblioteca', 'anadir', 'cambiarEstado', 'eliminar'];
$sesionValida = isset($_SESSION['usuario_id'])
    && filter_var($_SESSION['usuario_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;

if (in_array($accion, $accionesPrivadas, true) && !$sesionValida) {
    header('Location: index.php?accion=login');
    exit;
}
```

**Aislamiento de datos en Modelo (`LibroModel`):**
Todas las consultas filtran por `usuario_id` tomado de la sesión:
```php
// Ejemplo: obtenerLibros, agregarLibro, eliminarLibro, cambiarEstado, obtenerEstadisticas
$sql = "SELECT * FROM libros WHERE usuario_id = :usuario_id";
// ...
$stmt->bindValue(':usuario_id', $usuario_id, PDO::PARAM_INT);
```
→ **Imposible** que un usuario vea/modifique libros de otro, aunque manipule la URL o el `id` del formulario.

**Cierre de sesión (`UsuarioController::logout`):**
```php
$_SESSION = [];
setcookie(session_name(), "", time() - 3600, "/");
session_destroy();
header("Location: index.php?accion=login");
```

---

## 3. Pruebas Realizadas (Francisco Javier)

### 3.1 Plan de Pruebas

| ID | Caso de Prueba | Entrada / Acción | Resultado Esperado | Estado |
| :--- | :--- | :--- | :--- | :--- |
| **CP-01** | Registro usuario válido | Nombre, email único, pass ≥ 8, confirmación = pass | Cuenta creada, redirige a login, mensaje éxito | ✅ |
| **CP-02** | Registro email duplicado | Email ya existente | Error "Ese correo ya está registrado", permanencia en formulario | ✅ |
| **CP-03** | Registro password < 8 | Password "1234567" | Error "La contraseña debe tener al menos 8 caracteres" | ✅ |
| **CP-04** | Registro passwords no coinciden | pass ≠ confirm | Error "Las contraseñas no coinciden" | ✅ |
| **CP-05** | Login credenciales correctas | Email + pass válidos | Sesión iniciada, redirige a biblioteca, usuario en cabecera | ✅ |
| **CP-06** | Login credenciales incorrectas | Email válido + pass errónea | Error "Correo o contraseña incorrectos" | ✅ |
| **CP-07** | Login usuario inexistente | Email no registrado | Mismo error genérico (no revela existencia) | ✅ |
| **CP-08** | Acceso biblioteca sin login | URL directa a `?accion=biblioteca` | Redirige a login | ✅ |
| **CP-09** | Añadir libro válido | Título "El Quijote" (≤150) | Libro aparece en tabla, estadísticas se actualizan | ✅ |
| **CP-10** | Añadir libro título vacío | Título "" o solo espacios | Error "El título no puede estar vacío" | ✅ |
| **CP-11** | Añadir libro título > 150 | 151 caracteres | Error "El título no puede superar los 150 caracteres" | ✅ |
| **CP-12** | Cambiar estado leído↔pendiente | Click botón "Marcar como leído" | Estado cambia en tabla y BD, estadísticas actualizadas | ✅ |
| **CP-13** | Eliminar libro | Click "Eliminar" | Libro desaparece de tabla y BD, estadísticas actualizadas | ✅ |
| **CP-14** | Aislamiento usuario A vs B | Usuario A añade libros → logout → login Usuario B | Usuario B ve biblioteca vacía, sin libros de A | ✅ |
| **CP-15** | Manipulación ID libro ajeno | Usuario A intenta `eliminar?id=X` (libro de B) | `rowCount() = 0`, error "No se pudo eliminar", libro B intacto | ✅ |
| **CP-16** | Inyección SQL en login | Email `' OR '1'='1` | Tratada como literal, no rompe consulta, login falla | ✅ |
| **CP-17** | Inyección SQL en título libro | Título `'; DROP TABLE libros;--` | Guardado como texto literal, no ejecuta SQL | ✅ |
| **CP-18** | XSS en título libro | Título `<script>alert(1)</script>` | Escapado en vista (`htmlspecialchars`), se muestra literal | ✅ |
| **CP-19** | Fijación de sesión | Atacante fija PHPSESSID → víctima logina | `session_regenerate_id(true)` invalida ID antigua | ✅ |
| **CP-20** | Logout destruye sesión | Login → logout → botón "Atrás" del navegador | Redirige a login, no muestra biblioteca | ✅ |
| **CP-21** | Validación HTML5 + JS desactivado | Required, pattern, minlength en inputs | Validación nativa funciona, servidor valida también | ✅ |
| **CP-22** | Responsive (Pico.css) | Ventana móvil < 576px | Layout apilado, tablas con scroll horizontal, usable | ✅ |
| **CP-23** | Estadísticas correctas | 3 libros (2 leídos, 1 pendiente) | Total=3, Leídos=2, Pendientes=1, Progreso=66.7% | ✅ |
| **CP-24** | PRG en registro | Submit registro → F5 en login | No reenvía formulario, no duplica usuario | ✅ |
| **CP-25** | PRG en login | Submit login → F5 en biblioteca | No reenvía credenciales | ✅ |

### 3.2 Herramientas y Entorno

- **Navegadores:** Firefox 130+, Chrome 128+, Edge 128+ (modo incógnito para pruebas de aislamiento).
- **Base de datos:** MySQL 8.0 / MariaDB 10.11 (Docker `mysql:8`).
- **Servidor:** PHP 8.3 (builtin `php -S` + Docker `php:8.3-apache`).
- **Depuración:** `error_log()` en modelos, `var_dump()` temporal, inspector de red (pestaña Network) para seguir redirecciones 302 y cookies de sesión.

### 3.3 Cobertura

- **Funcional:** 100% de historias de usuario (registro, login, CRUD libros, stats, logout).
- **Seguridad:** Inyección SQL, XSS, fijación de sesión, enumeración de usuarios, aislamiento horizontal.
- **Usabilidad:** Validación cliente + servidor, mensajes flash, PRG, responsive.
- **Límites:** Longitudes máximas (nombre 100, email 150, título 150, pass ≥ 8).

---

## 4. Dificultades Encontradas (Equipo Completo)

| Dificultad | Descripción | Solución Adoptada |
| :--- | :--- | :--- |
| **1. Configuración Docker + PDO + MySQL** | Al principio la conexión fallaba con `host=localhost` dentro del contenedor PHP. | Usar `host=db` (nombre del servicio en `docker-compose.yml`) y asegurar que ambos contenedores comparten red. Añadir `charset=utf8mb4` al DSN. |
| **2. Sesión no persistía entre peticiones** | `session_start()` estaba después de salida HTML en alguna vista. | Mover `session_start()` **al principio absoluto** de `public/index.php` (antes de cualquier `require` o `echo`). Verificar `session_status()`. |
| **3. Redirección en bucle (login → biblioteca → login)** | `comprobarSesion()` en `BibliotecaController` no validaba bien `usuario_id` (string vs int, o nulo). | Validación robusta: `filter_var($id, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false`. Igual en `index.php`. |
| **4. Flash messages perdidos en redirección** | Variables `$_SESSION['error']` se borraban antes de mostrar la vista. | Patrón **PRG + Flash**: guardar en sesión *antes* del `header('Location:...')`, leer y `unset` **en la vista destino** (controlador). |
| **5. `password_hash` devuelve string largo** | Campo `password` en BD definido como `VARCHAR(60)` → truncaba hash bcrypt (60+ chars). | Cambiar a `VARCHAR(255)` en `database.sql` y migrar. |
| **6. `ON DELETE CASCADE` no funcionaba** | Motor de tabla era `MyISAM` en primer borrador. | Forzar `ENGINE=InnoDB` en ambas tablas (clave foránea requiere InnoDB). |
| **7. Estadísticas mostraban `NULL`** | `SUM(CASE...)` devolvía `NULL` si no había filas. | Usar `COALESCE(SUM(...), 0)` en la consulta SQL de `obtenerEstadisticas()`. |
| **8. Separación MVC real vs "todo en index.php"** | Tentación inicial de poner lógica en `index.php` o vistas. | Disciplina de código: controladores **solo** en `controlador/`, modelos **solo** en `modelo/`, vistas **solo** HTML+PHP de plantilla. Revisión cruzada en cada PR/commit. |
| **9. Justificar `UsuarioController.php` ante el enunciado** | El enunciado pide `BibliotecaController` y "permite auxiliares justificados". | Documentar en la memoria (apartado 2.2) con SRP, cohesión, testabilidad, escalabilidad. |
| **10. Capturas de pantalla representativas** | Necesidad de mostrar: registro, login, biblioteca con datos, estadísticas, aislamiento multiusuario. | Secuencia de pruebas manuales: registrar usuario A → añadir 3 libros → marcar 2 leídos → capturar → logout → registrar usuario B → capturar biblioteca vacía → login A → capturar con datos. |

---

## 5. Conclusiones

El proyecto **MyBook** cumple íntegramente los requisitos del apartado 9.1:

- ✅ **Arquitectura MVC** con separación real de capas y Front Controller.
- ✅ **PDO + Prepared Statements** en 100% de consultas.
- ✅ **Autenticación segura** (hash, regeneración de sesión, logout completo).
- ✅ **Aislamiento multiusuario** a nivel de BD (FK + `usuario_id` en sesión) y controlador.
- ✅ **CRUD completo de libros** con validación cliente/servidor.
- ✅ **Estadísticas dinámicas** (total, leídos, pendientes, % + barra de progreso).
- ✅ **Código limpio, tipado estricto, namespaces, inyección de dependencias**.
- ✅ **Documentación completa**: README (instalación, uso, capturas) + Memoria (diseño, justificaciones, pruebas, dificultades).

El trabajo en equipo, la revisión de código cruzada y la prueba continua han permitido entregar un proyecto robusto, mantenible y listo para ampliar (ej. categorías, favoritos, API REST, tests automatizados con PHPUnit).

---

**Firmas:**

- Alejandro Durillo Vargas  
- Javier Hons Barroso  
- Francisco Javier Córdoba Rubio  

**Fecha:** 11 de diciembre de 2026