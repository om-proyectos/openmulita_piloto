# 04 - Arquitectura del Sistema

> Entendé cómo funciona openMulita Piloto internamente

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

openMulita Piloto utiliza una **arquitectura MVC (Modelo-Vista-Controlador) personalizada**, diseñada para ser simple, flexible y fácil de extender.

### Diagrama de Arquitectura

```
┌─────────────────────────────────────────────────────────────────┐
│                         NAVEGADOR WEB                           │
│                      (Solicitud HTTP)                           │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        index.php                                │
│                    (Punto de Entrada)                           │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                     sistema.php                                 │
│                  (Controlador Principal)                        │
│              - Inicia sesión                                   │
│              - Carga configuraciones                           │
│              - Define variables globales                       │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│              modulos/enrutador_general.php                      │
│                   (Enrutador Central)                           │
│              - Recibe: modulo, gestion, accion                 │
│              - Valida parámetros POST                          │
│              - Carga el controlador correspondiente            │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                    CONTROLADOR (C)                              │
│         modulos/[MODULO]/PHP/controladores/                     │
│              - Recibe datos del usuario                        │
│              - Controla permisos                               │
│              - Ejecuta lógica de negocio                       │
│              - Interactúa con Modelos                          │
│              - Renderiza Vistas                                │
└─────────────────────────────────────────────────────────────────┘
                    │                       │
          ┌─────────┘                       └─────────┐
          ▼                                           ▼
┌──────────────────┐                    ┌──────────────────┐
│     MODELO (M)   │                    │     VISTA (V)    │
│ modulos/[MODULO] │                    │ modulos/[MODULO] │
│ /PHP/modelos/    │                    │ /PHP/vistas/     │
│                  │                    │                  │
│ - Acceso a BD    │                    │ - Templates PHP  │
│ - Consultas SQL  │                    │ - HTML + Gentella│
│ - Validaciones   │                    │ - Interfaz UI    │
│ - Reglas negocio │                    │ - Componentes UI │
└──────────────────┘                    └──────────────────┘
          │
          ▼
┌─────────────────────────────────────────────────────────────────┐
│                      BASE DE DATOS                              │
│                         MySQL                                   │
│              - Tablas del sistema                              │
│              - Datos de usuarios                               │
│              - Configuraciones                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🏗️ Patrón MVC Personalizado

### Componentes del MVC

| Componente | Responsabilidad | Ubicación |
|------------|-----------------|-----------|
| **Modelo** | Acceso a datos, lógica de negocio, validaciones | `modulos/[MODULO]/PHP/modelos/` |
| **Vista** | Presentación, UI, templates HTML | `modulos/[MODULO]/PHP/vistas/` |
| **Controlador** | Control de flujo, permisos, coordinación | `modulos/[MODULO]/PHP/controladores/` |

### Flujo Básico

```
1. Usuario → Solicita página (HTTP Request)
2. index.php → Recibe la solicitud
3. sistema.php → Inicializa el sistema
4. enrutador_general.php → Determina qué módulo/gestión/acción ejecutar
5. Controlador → Procesa la solicitud
6. Modelo → Obtiene/guarda datos en la BD
7. Controlador → Renderiza la Vista
8. Vista → Genera HTML y lo envía al navegador
9. Navegador → Muestra la página al usuario
```

---

## 🔄 Flujo de Request Detallado

### Paso 1: Punto de Entrada (`index.php`)

**Ubicación:** `/index.php`

**Responsabilidades:**
- ✅ Inicializar variables de usuario
- ✅ Iniciar sesión (`session_start()`)
- ✅ Manejar login/logout
- ✅ Redirigir a `sistema.php` si el login es exitoso

**Código simplificado:**
```php
<?php
// Inicializar array de usuario
$usuario = array(
    "idRegistro" => "0",
    "nombre" => "0",
    "clave" => "0",
    // ... más campos
);

// Cargar modelo de usuarios
include_once('modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php');
$objUsuario = new sistema_usuarios_modelo();

// Iniciar sesión
@session_start();

// Verificar si hay sesión activa
if(isset($_SESSION['UID']) && $_SESSION['UID'] != ''){
    // Usuario logueado → cargar sistema.php
    include("sistema.php");
} else {
    // Mostrar formulario de login
    $interfaz = 'web/templatePHP/generico/form_inicio.php';
    include("$interfaz");
}
?>
```

---

### Paso 2: Sistema Principal (`sistema.php`)

**Ubicación:** `/sistema.php`

**Responsabilidades:**
- ✅ Cargar configuraciones globales
- ✅ Verificar sesión de usuario
- ✅ Incluir la interfaz principal

**Código:**
```php
<?php
include("configuracion/globales.php");

if(isset($SISUSER)){
    $interfaz = "web/interface.php";
    include("$interfaz");
} else {
    include('index.php');
}
?>
```

---

### Paso 3: Enrutador General

**Ubicación:** `modulos/enrutador_general.php`

**Responsabilidades:**
- ✅ Recibir parámetros de request (`modulo`, `gestion`, `accion`, `formulario`)
- ✅ Validar y sanitizar datos POST
- ✅ Cargar el controlador correspondiente
- ✅ Ejecutar el método `procesar()` del controlador

**Parámetros que maneja:**

| Parámetro | Tipo | Descripción | Ejemplo |
|-----------|------|-------------|---------|
| `modulo` | REQUEST | Módulo del sistema | `sistema`, `perfil` |
| `gestion` | REQUEST | Gestión dentro del módulo | `usuarios`, `modulos` |
| `accion` | POST | Acción a ejecutar | `usuarioGuardar`, `moduloActivar` |
| `formulario` | POST | Formulario a mostrar | `usuarioFicha`, `dashboard` |

**Función principal `validarPost()`:**
```php
function validarPost($clavePost, $defecto = ""){
    // Valida si existe el parámetro POST
    // Retorna el valor o un defecto si no existe
    $retorno = isset($_POST[$clavePost]) ? $_POST[$clavePost] : $defecto;
    return $retorno;
}
```

**Flujo del enrutador:**
```php
<?php
// 1. Recibir parámetros
$MODULO   = $_REQUEST['modulo'];
$GESTION  = $_REQUEST['gestion'];
$ACCION   = $_POST["accion"];
$FORMULARIO = $_POST["formulario"];

// 2. Construir nombre del controlador
$controlador = $MODULO."_".$GESTION."_controlador";
$rutaControlador = "modulos/".$MODULO."/PHP/controladores/".$controlador.".php";

// 3. Cargar controlador si existe
if (file_exists($rutaControlador)) {
    include("$rutaControlador");
    $objControlador = new $controlador();
    $objControlador->constructor(...);
    $objControlador->procesar();
} else {
    // Controlador por defecto (sistema)
    include('modulos/sistema/PHP/controladores/sistema_sistema_controlador.php');
    // ... ejecutar por defecto
}
?>
```

---

### Paso 4: Controlador

**Ubicación:** `modulos/[MODULO]/PHP/controladores/[MODULO]_[GESTION]_controlador.php`

**Responsabilidades:**
- ✅ Recibir datos del usuario
- ✅ Controlar permisos de acceso
- ✅ Ejecutar lógica de negocio
- ✅ Interactuar con modelos
- ✅ Renderizar vistas
- ✅ Manejar respuestas y mensajes

**Estructura base de un controlador:**
```php
<?php
class sistema_sistema_controlador {
    
    // Propiedades protegidas
    protected $modulo;
    protected $gestion;
    protected $accion;
    protected $formulario;
    protected $arrayDatos;
    protected $idioma;
    protected $respuesta;
    protected $mensaje;
    protected $idUsuario;
    protected $clave;
    protected $codigoTransaccion;
    protected $objPermiso;
    protected $objTransaccion;
    
    // Constructor
    public function constructor($modulo, $gestion, $accion, $formulario, 
                                $arrayDatos, $idioma, $idUsuario, 
                                $clave = '', $codigo = '') {
        $this->modulo = $modulo;
        $this->gestion = $gestion;
        $this->accion = $accion;
        $this->formulario = $formulario;
        $this->arrayDatos = $arrayDatos;
        $this->idioma = $idioma;
        $this->idUsuario = $idUsuario;
        $this->clave = $clave;
        $this->codigoTransaccion = $codigo;
        $this->objPermiso = new sistema_permisos_modelo();
        $this->objTransaccion = new sistema_usuariosTransacciones_modelo();
    }
    
    // Método principal de procesamiento
    public function procesar() {
        // 1. Determinar qué acción ejecutar
        // 2. Controlar permisos
        // 3. Ejecutar método de acción
        // 4. Renderizar vista o devolver respuesta
    }
    
    // Métodos de acción (ejemplos)
    public function accion_dashboardGeneral() {
        $this->renderizar('sistema_dashboard');
    }
    
    public function accion_moduloActivar() {
        $objModulo = new sistema_modulos_modelo();
        $this->respuesta = $objModulo->cambioEstado(2);
        $this->renderFormularios();
    }
    
    // Método para renderizar vistas
    protected function renderizar($archivo) {
        include("modulos/".$this->modulo."/PHP/vistas/".$archivo.".php");
    }
}
?>
```

**Métodos comunes en controladores:**

| Método | Propósito |
|--------|-----------|
| `constructor()` | Inicializa el controlador con parámetros |
| `procesar()` | Método principal que ejecuta la lógica |
| `accion_[nombre]()` | Métodos de acción específicos |
| `renderizar($archivo)` | Incluye y muestra una vista |
| `renderFormularios()` | Renderiza formularios específicos |
| `controlPermiso($accion)` | Valida permisos del usuario |
| `validadorClave()` | Valida la contraseña del usuario |

---

### Paso 5: Modelo

**Ubicación:** `modulos/[MODULO]/PHP/modelos/[MODULO]_[MODELO]_modelo.php`

**Responsabilidades:**
- ✅ Conexión a base de datos
- ✅ Ejecutar consultas SQL
- ✅ Validar datos
- ✅ Implementar reglas de negocio
- ✅ Retornar datos al controlador

**Jerarquía de modelos:**

```
sistema_sistema_modelo (Clase padre - ORM base)
    │
    ├── sistema_usuarios_modelo
    ├── sistema_permisos_modelo
    ├── sistema_modulos_modelo
    ├── sistema_gestiones_modelo
    └── ... (otros modelos)
```

**Estructura base de un modelo:**
```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

class sistema_usuarios_modelo extends sistema_sistema_modelo {
    
    // Propiedades (mapeo de tabla)
    protected $idUsuario;
    protected $nombre;
    protected $mail;
    protected $clave;
    protected $imagen;
    protected $descripcion;
    protected $idEstado;
    protected $motivo;
    
    // Constructor
    public function constructor($usuario, $idUsuario = null) {
        $this->idUsuario = $this->validarEntrada($usuario, 'idRegistro');
        $this->nombre = $this->validarEntrada($usuario, 'nombre');
        $this->mail = $this->validarEntrada($usuario, 'mail');
        $this->clave = $this->validarEntrada($usuario, 'clave');
        // ... más campos
    }
    
    // Métodos de carga
    public function cargar($idUsuario) {
        $sql = "SELECT su_idUsuario, su_nombreUsuario, su_mailUsuario, ...
                FROM sistema_usuarios
                WHERE su_idUsuario = :idUsuario";
        $arrayDatos = array('idUsuario' => $idUsuario);
        $listaPdo = $this->traerResultado($sql, $arrayDatos);
        // ... cargar datos en propiedades
    }
    
    // Métodos de acción (CRUD)
    public function ingresar() {
        $clave = $this->codificacionClave($this->clave);
        $sql = "SELECT fun_sistema_usuarios_ingresar(:nombre, :mail, :clave, ...) 
                AS funcion_retorno";
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    public function guardar() {
        $sql = "SELECT fun_sistema_usuarios_guardar(:idUsuario, :mail, ...) 
                AS funcion_retorno";
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    public function cambioEstado($estado) {
        $sql = "SELECT fun_sistema_usuarios_cambioEstado(:idUsuario, :idEstado, ...) 
                AS funcion_retorno";
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    // Métodos de utilidad
    public function obtenerNombre() {
        return $this->nombre;
    }
    
    public function loginUsuario() {
        // Lógica de autenticación
        // ...
        return $paso;
    }
}
?>
```

**Métodos heredados de `sistema_sistema_modelo`:**

| Método | Propósito |
|--------|-----------|
| `traerResultado($sql, $datos)` | Ejecuta SELECT y retorna resultados |
| `ejecutarFuncion($sql, $datos)` | Ejecuta funciones almacenadas |
| `validarEntrada($array, $clave)` | Valida y sanitiza datos de entrada |
| `constructor($datos, $idUsuario)` | Inicializa el modelo |

---

### Paso 6: Vista

**Ubicación:** `modulos/[MODULO]/PHP/vistas/[ARCHIVO].php`

**Responsabilidades:**
- ✅ Presentar datos al usuario
- ✅ Usar templates de Gentella
- ✅ Mostrar formularios y tablas
- ✅ Renderizar componentes UI

**Estructura de una vista:**
```php
<?php
// Las vistas reciben variables del controlador
// Ejemplo: sistema_dashboard.php
?>
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <h3>Dashboard General</h3>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_content">
                        <!-- Contenido de la vista -->
                        <p>Bienvenido al sistema openMulita Piloto</p>
                        
                        <!-- Ejemplo de datos del controlador -->
                        <div class="row top_tiles">
                            <div class="col-md-3 tile tile_count">
                                <span class="tile_count_label">Total Usuarios</span>
                                <span class="tile_count_number"><?php echo $totalUsuarios; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
```

---

## 🎯 Sistema de Enrutamiento

### Variables de Enrutamiento

El sistema usa 4 variables principales para determinar qué ejecutar:

```
┌──────────────────────────────────────────────────────────────┐
│  $_REQUEST['modulo']     → Módulo del sistema               │
│  $_REQUEST['gestion']    → Gestión dentro del módulo        │
│  $_POST['accion']        → Acción a ejecutar                │
│  $_POST['formulario']    → Formulario a mostrar             │
└──────────────────────────────────────────────────────────────┘
```

### Ejemplos de Enrutamiento

| Módulo | Gestión | Acción | Formulario | Resultado |
|--------|---------|--------|------------|-----------|
| `sistema` | `usuarios` | `usuarioGuardar` | `usuarioFicha` | Guarda usuario y muestra ficha |
| `sistema` | `modulos` | `moduloActivar` | `modulosListar` | Activa módulo y lista módulos |
| `perfil` | `usuarios` | `perfilModificar` | `perfilFicha` | Modifica perfil del usuario |
| `sistema` | `` | `` | `dashboardGeneral` | Muestra dashboard principal |

### Flujo de Decisión del Enrutador

```
┌─────────────────────────────────────────────────────────┐
│  ¿Existe módulo y gestión?                              │
└─────────────────────────────────────────────────────────┘
                    │
         ┌──────────┴──────────┐
         │ SÍ                  │ NO
         ▼                     ▼
┌─────────────────┐   ┌─────────────────┐
│ Cargar          │   │ Cargar          │
│ controlador     │   │ sistema_sistema │
│ específico      │   │ (por defecto)   │
└─────────────────┘   └─────────────────┘
         │                     │
         └──────────┬──────────┘
                    ▼
         ┌─────────────────────┐
         │ Ejecutar procesar() │
         └─────────────────────┘
                    │
         ┌──────────┴──────────┐
         │                     │
         ▼                     ▼
┌─────────────────┐   ┌─────────────────┐
│ ¿Hay acción?    │   │ ¿Hay formulario?│
│ → Ejecutar      │   │ → Renderizar    │
│   acción        │   │   formulario    │
└─────────────────┘   └─────────────────┘
```

---

## 🔐 Gestión de Sesiones y Autenticación

### Variables de Sesión

| Variable | Propósito | Ejemplo |
|----------|-----------|---------|
| `$_SESSION['UID']` | ID del usuario logueado | `5` |
| `$_SESSION['UUSER']` | Nombre de usuario | `mulitaAdmin` |
| `$_SESSION['suPoder']` | Nivel de permiso | `desarrollador`, `estandar` |
| `$_SESSION['desarollador']` | Flag de desarrollador | `''` (vacío) |

### Flujo de Autenticación

```
1. Usuario ingresa credenciales (form_inicio.php)
   ↓
2. index.php recibe POST con nombre y clave
   ↓
3. sistema_usuarios_modelo.loginUsuario()
   - Busca usuario en BD
   - Valida contraseña (codificacionClave)
   - Verifica estado del usuario
   ↓
4. Si es correcto:
   - Crea $_SESSION['UID']
   - Crea $_SESSION['UUSER']
   - Registra login en BD
   - Redirige a sistema.php
   ↓
5. Si es incorrecto:
   - Muestra error
   - Registra intento fallido
   - Bloquea si > 3 intentos
```

### Sistema de Poder de Usuario

El "poder" es el nivel de permiso del usuario:

```php
// En globales.php o sistema.php
$objUsuario = new sistema_usuarios_modelo();
$objUsuario->cargarUsuarioSistema($SISUSER);
$validar = $objUsuario->obtenerPoderUsuario($SISUSER);
$_SESSION['suPoder'] = $validar;

// Valores posibles:
// - 'desarrollador' → Acceso total
// - 'administrador' → Acceso administrativo
// - 'estandar' → Acceso básico
```

**Uso en controladores:**
```php
public function controlPermiso($accion) {
    // Perfil siempre accesible
    if($accion == "perfilModificar" || $accion == "perfilCambioClave") {
        return TRUE;
    }
    
    // Validar permiso específico
    $pemisosUsuario = $this->objPermiso->validarPermisoUsuario(
        $this->idUsuario, 
        $this->modulo, 
        $this->gestion, 
        $accion
    );
    
    // 1000 = tiene permiso
    if($pemisosUsuario == 1000) {
        return TRUE;
    } else {
        return FALSE;
    }
}
```

---

## 🗄️ ORM Personalizado

### Jerarquía de Clases ORM

```
sistema_bases_controlador (Base de conexión)
    │
    └── sistema_bases_pdoMysql_modelo (Implementación PDO)
            │
            └── sistema_sistema_modelo (Modelo base del sistema)
                    │
                    ├── sistema_usuarios_modelo
                    ├── sistema_permisos_modelo
                    ├── sistema_modulos_modelo
                    └── ... (más modelos)
```

### Métodos ORM Principales

| Método | Clase | Propósito |
|--------|-------|-----------|
| `traerResultado($sql, $datos)` | `sistema_bases_pdoMysql_modelo` | Ejecutar SELECT |
| `ejecutarFuncion($sql, $datos)` | `sistema_bases_pdoMysql_modelo` | Ejecutar función BD |
| `validarEntrada($array, $clave)` | `sistema_sistema_modelo` | Sanitizar datos |

### Ejemplo de Uso de ORM

```php
// En un modelo
public function listar($filtros = array()) {
    $sql = "SELECT su_idUsuario AS idRegistro,
                   su_nombreUsuario AS nombre,
                   su_mailUsuario AS mail
            FROM sistema_usuarios
            WHERE su_idEstado IN (2, 5)";
    
    // Agregar filtros dinámicos
    if(isset($filtros['buscar']) && $filtros['buscar'] != "") {
        $sql .= " AND (su_nombreUsuario LIKE ('%".$filtros['buscar']."%')
                   OR su_mailUsuario LIKE ('%".$filtros['buscar']."%'))";
    }
    
    // Ejecutar consulta
    $arrayDatos = array();
    $lista = $this->traerResultado($sql, $arrayDatos);
    
    return $lista;
}
```

---

## 📊 Transacciones y Trazabilidad

### Sistema de Transacciones

Cada acción importante del usuario queda registrada:

```php
// En el controlador
$this->objTransaccion = new sistema_usuariosTransacciones_modelo();

// Generar código único de transacción
$CODIGOTRANSACCION = $this->objTransaccion->generarCodigo();

// En procesar(), registrar transacción
$this->objTransaccion->constructor($this->idUsuario);
$respuesta = $this->objTransaccion->ingresarTransaccion(
    $this->modulo, 
    $this->gestion, 
    $this->accion,
    $this->codigoTransaccion
);

// Finalizar transacción con resultado
$this->objTransaccion->finalizarTransaccion(
    $this->codigoTransaccion, 
    $this->mensaje, 
    $this->respuesta
);
```

### Código de Transacción

- **Propósito:** Identificador único para cada operación
- **Generación:** Método `generarCodigo()` en `sistema_usuariosTransacciones_modelo`
- **Uso:** Trazabilidad de movimientos del usuario

---

## 🧩 Integración con Gentella

### Estructura de Templates

```
web/
├── interface.php              ← Interface principal
├── templatePHP/
│   ├── generico/
│   │   ├── form_inicio.php   ← Login
│   │   └── ...
│   └── sistema/
│       ├── menu_izquierda.php ← Menú lateral
│       └── ...
├── vendors/                   ← Librerías JS (Gentella)
├── build/                     ← Assets compilados
├── css/                       ← CSS personalizado
└── js/                        ← JS personalizado
```

### Interface Principal (`web/interface.php`)

```php
<?php
include("configuracion/globales.php");
include_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

$objUsuario = new sistema_sistema_modelo();
$objUsuario->constructor("", $SISUSER);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Meta tags, CSS de Gentella, etc. -->
</head>
<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            <!-- Menú lateral -->
            <?php include('web/templatePHP/sistema/menu_izquierda.php'); ?>
            
            <!-- Top bar -->
            <?php include('web/templatePHP/sistema/top_bar.php'); ?>
            
            <!-- Contenido principal -->
            <div class="right_col" role="main">
                <!-- Aquí se inyecta el contenido de cada módulo -->
                <?php include($vistaDelControlador); ?>
            </div>
        </div>
    </div>
    
    <!-- Scripts de Gentella -->
</body>
</html>
```

---

## 📁 Archivos Clave del Sistema

| Archivo | Propósito | Tipo |
|---------|-----------|------|
| `index.php` | Punto de entrada, login | PHP |
| `sistema.php` | Controlador principal | PHP |
| `sistema_ajax.php` | Endpoints AJAX | PHP |
| `sistema_ws.php` | Web Services | PHP |
| `ws.php` | Interface de Web Services | PHP |
| `perfil.php` | Gestión de perfil | PHP |
| `mulita` | CLI del sistema | PHP (shell) |
| `modulos/enrutador_general.php` | Enrutador central | PHP |
| `configuracion/globales.php` | Configuraciones globales | PHP |

---

## 🎯 Próximos Pasos

Ahora que entendés la arquitectura:

1. 📁 **[Estructura de Directorios](05-estructura.md)** - Conocé la organización de archivos
2. 🎨 **[Interfaz Gentella](06-gentella.md)** - Aprendé sobre el template UI
3. 💻 **[Sistema de Módulos](07-modulos.md)** - Creá tus propios módulos

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 🏗️ Arquitectura MVC | [Patrón MVC](https://es.wikipedia.org/wiki/Modelo%E2%80%93vista%E2%80%93controlador) |
| 🗄️ ORM | [Object-Relational Mapping](https://es.wikipedia.org/wiki/Mapeo_objeto-relacional) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Instalación](03-instalacion.md) | **Sección siguiente:** [Estructura de Directorios](05-estructura.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
