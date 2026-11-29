# Prueba 1: PHP y Servicios Web — Sistema de Administración de Rifa

Proyecto desarrollado para la asignatura de **Programación Web** (Facultad de Ingeniería, Departamento de Ciencia de Datos e Informática — **Universidad de Playa Ancha**).

La solución implementa dos componentes independientes en **PHP nativo** utilizando manejo de sesiones (`$_SESSION`), métodos HTTP (`GET` y `POST`), validación de formularios, carga de archivos en servidor y persistencia de datos mediante archivos planos en formato **JSON**.

---

## Video Demostrativo

* **Enlace al video (máx. 8 min):** `[PEGAR_AQUI_EL_ENLACE_DE_YOUTUBE_O_GOOGLE_DRIVE]`

---

## Estructura del Proyecto

```text
prueba1programacion_web/
├── API/                               # Parte 1: Servicios Web (API REST)
│   ├── actualizar_participante.php    # Modifica datos de un participante (POST)
│   ├── eliminar_participante.php      # Elimina un participante por ID (GET)
│   ├── login.php                      # Autenticación e inicio de sesión API (POST)
│   ├── participantes.php              # Consulta y/o registro de participantes
│   ├── premios.php                    # Consulta de premios disponibles (GET)
│   ├── rifa.php                       # Operación de registro/sorteo en API (POST)
│   ├── salir.php                      # Cierre de sesión de la API (GET)
│   └── verificar_sesion.php           # Validación de sesión activa para rutas protegidas
├── comprobantes/                      # Directorio de almacenamiento de archivos subidos
├── archivos.php                       # Visualización protegida de comprobantes cargados
├── buscar.php                         # Búsqueda de participantes mediante GET
├── captcha.php                        # Generador dinámico de operación matemática CAPTCHA
├── index.php                          # Inicio de sesión web con validación de CAPTCHA
├── panel.php                          # Panel principal protegido por sesión
├── participantes.json                 # Base de datos JSON de participantes
├── premios.json                       # Base de datos JSON de premios
## Parte 1: API REST (`API/`)

Servicios web diseñados para ser consumidos mediante clientes HTTP (como **Postman**), operando sobre `participantes.json` y `premios.json` con control de acceso basado en sesiones.

| Servicio / Endpoint | Método | Protegido | Descripción |
| :--- | :---: | :---: | :--- |
| `API/login.php` | `POST` | No | Valida credenciales (`usuario`, `password`) e inicia la sesión en el servidor. |
| `API/participantes.php` | `GET` | Sí | Retorna la lista de participantes registrados (`ID`, `nombre`, `apellido`, `número de rifa`). |
| `API/premios.php` | `GET` | Sí | Retorna los premios desde `premios.json` (`ID`, `nombre`, `descripción`, `estado`). |
| `API/rifa.php` / `API/participantes.php` | `POST` | Sí | Registra un nuevo participante en `participantes.json`. |
| `API/actualizar_participante.php` | `POST` | Sí | Actualiza los datos de un participante existente identificándolo por su `ID`. |
| `API/eliminar_participante.php` | `GET` | Sí | Elimina un participante de `participantes.json` recibiendo su `ID` por parámetro URL. |
| `API/salir.php` | `GET` | Sí | Cierra y destruye la sesión activa, revocando el acceso a los endpoints protegidos. |

---

## Parte 2: Sistema Web PHP

Aplicación web con interfaz de usuario y control de acceso mediante `$_SESSION`:

1. **Inicio de Sesión y CAPTCHA (`index.php` / `captcha.php`):**
   * Autenticación mediante formulario `POST` (`userupla` / `upla123`).
   * Generación aleatoria de una operación matemática sencilla almacenada en `$_SESSION`, que se regenera tras cada intento fallido.
2. **Panel Protegido (`panel.php`):**
   * Verifica la existencia de una sesión activa; si no existe, redirige automáticamente a `index.php`.
3. **Reserva de Números (`rifa.php`):**
   * Permite agregar y quitar números de rifa a un valor unitario de **$2.000**.
   * Mantiene la cantidad y el total calculado (`cantidad × $2.000`) en variables de sesión, persistiendo al recargar con `F5` y bloqueando valores negativos.
4. **Búsqueda de Participantes (`buscar.php`):**
   * Consulta vía `GET` evaluando simultáneamente **Nombre**, **Apellido**, **Ciudad** y **Categoría** (incluyendo el caso base: *Universidad / Playa Ancha / Valparaiso / Grupo A*).
5. **Gestión de Comprobantes (`subir_comprobante.php` / `archivos.php`):**
   * Módulos protegidos por sesión para subir archivos al directorio `/comprobantes/` y listar los archivos almacenados en el servidor.
6. **Cierre de Sesión (`salir.php`):**
   * Libera y destruye la sesión activa (`session_unset()`, `session_destroy()`) y redirige a `index.php`.
├── rifa.php                           # Módulo de reserva de números con persistencia en sesión
├── salir.php                          # Destrucción de sesión web y redirección a inicio
└── subir_comprobante.php              # Formulario protegido para carga de comprobantes
