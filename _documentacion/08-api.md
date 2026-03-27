# 08 - API y Web Services

> Aprendé a usar y crear endpoints AJAX y Web Services en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

openMulita Piloto proporciona dos mecanismos principales para la comunicación asíncrona y la integración con sistemas externos:

| Mecanismo | Propósito | Tipo |
|-----------|-----------|------|
| **AJAX** | Peticiones asíncronas desde el navegador | Cliente-Servidor |
| **Web Services** | Integración con sistemas externos | Servidor-Servidor |

### Arquitectura de Comunicación

```
┌──────────────────────────────────────────────────────────────────┐
│                         CLIENTES                                 │
├──────────────────────────────────────────────────────────────────┤
│  🌐 Navegador (AJAX)          🔌 Sistema Externo (WS)           │
└──────────────────────────────────────────────────────────────────┘
            │                              │
            ▼                              ▼
┌──────────────────────┐      ┌──────────────────────┐
│  sistema_ajax.php    │      │   sistema_ws.php     │
│  (Endpoints AJAX)    │      │   (Web Services)     │
└──────────────────────┘      └──────────────────────┘
            │                              │
            └──────────┬───────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────────────────────────┐
│                    CONTROLADORES (MVC)                           │
│         modulos/[MODULO]/PHP/controladores/                      │
└──────────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────────────────────────┐
│                      MODELOS (ORM)                               │
│         modulos/[MODULO]/PHP/modelos/                            │
└──────────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────────────────────────┐
│                       BASE DE DATOS                              │
│                          MySQL                                   │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🌐 Endpoints AJAX

### ¿Qué es AJAX?

**AJAX** (Asynchronous JavaScript and XML) permite realizar peticiones asíncronas al servidor sin recargar la página completa.

### Archivo Principal: `sistema_ajax.php`

**Ubicación:** `/sistema_ajax.php`

**Propósito:** Punto de entrada central para todas las peticiones AJAX del sistema.

**Código:**
```php
<?php
include("configuracion/globales.php");

// Recibir parámetro de identificación
@$paramtro = $_POST['parametro'];

// Enrutar a diferentes handlers AJAX
if($paramtro == 'listaGestiones'){
    require_once("modulos/sistema/PHP/ajax/select_modulosGestion.php");
}

if($paramtro == 'listaPermisos'){
    require_once("modulos/sistema/PHP/ajax/select_gestionPermisos.php");
}

// cargarAjax
?>
```

**Funcionamiento:**
1. ✅ Recibe petición AJAX con parámetro `parametro`
2. ✅ Enruta a diferentes archivos según el valor
3. ✅ Cada archivo retorna HTML o JSON
4. ✅ El JavaScript del navegador procesa la respuesta

---

### Endpoints AJAX Disponibles

#### 1. `listaGestiones` - Obtener Gestiones de un Módulo

**Propósito:** Cargar dinámicamente las gestiones disponibles para un módulo seleccionado.

**Archivo:** `modulos/sistema/PHP/ajax/select_modulosGestion.php`

**Código:**
```php
<?php
// Recibir ID del módulo
$idModulo = $_POST['idModulo'];

// Cargar modelo de gestiones
require_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
$objGestiones = new sistema_gestiones_modelo();

// Mostrar opción por defecto
echo("<option value=''>Ninguno</option>");

// Si hay módulo seleccionado, cargar gestiones
if($idModulo != 0){
    $listas = $objGestiones->listaSelect($idModulo);
    
    foreach($listas AS $lista){
        echo("<option value='".$lista['idRegistro']."'>".$lista['nombre']."</option>");
    }
}
?>
```

**Petición AJAX:**
```javascript
$.ajax({
    url: 'sistema_ajax.php',
    type: 'POST',
    data: {
        parametro: 'listaGestiones',
        idModulo: 5
    },
    success: function(respuesta) {
        // respuesta contiene el HTML con las opciones <option>
        $('#selectGestiones').html(respuesta);
    },
    error: function() {
        alert('Error al cargar gestiones');
    }
});
```

**Respuesta HTML:**
```html
<option value=''>Ninguno</option>
<option value='1'>Usuarios</option>
<option value='2'>Permisos</option>
<option value='3'>Módulos</option>
```

---

#### 2. `listaPermisos` - Obtener Permisos de una Gestión

**Propósito:** Cargar dinámicamente los permisos (acciones) disponibles para una gestión.

**Archivo:** `modulos/sistema/PHP/ajax/select_gestionPermisos.php`

**Código:**
```php
<?php
// Recibir ID de la gestión
$idGestion = $_POST['idGestion'];

// Cargar modelo de acciones
require_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
$objAcciones = new sistema_acciones_modelo();

// Mostrar opción por defecto
echo("<option value=''>Ninguno</option>");

if($idGestion != 0){
    $filtros = array('idGestion' => $idGestion);
    $listas = $objAcciones->listaSelect($filtros);
    
    // Agregar opción "Todos"
    echo("<option value='todos'>Todos</option>");
    
    foreach($listas AS $lista){
        echo("<option value='".$lista['idRegistro']."'>".$lista['nombre']."</option>");
    }
}
?>
```

**Petición AJAX:**
```javascript
$.ajax({
    url: 'sistema_ajax.php',
    type: 'POST',
    data: {
        parametro: 'listaPermisos',
        idGestion: 3
    },
    success: function(respuesta) {
        $('#selectPermisos').html(respuesta);
    }
});
```

**Respuesta HTML:**
```html
<option value=''>Ninguno</option>
<option value='todos'>Todos</option>
<option value='1'>usuarioIngresar</option>
<option value='2'>usuarioModificar</option>
<option value='3'>usuarioActivar</option>
```

---

### Crear Nuevos Endpoints AJAX

#### Paso 1: Crear Archivo AJAX

**Archivo:** `modulos/[modulo]/PHP/ajax/[nombre]_ajax.php`

**Ejemplo:** `modulos/productos/PHP/ajax/productos_buscar_ajax.php`

```php
<?php
/**
 * Endpoint AJAX: Buscar productos
 * Retorna lista de productos en formato JSON
 */

require_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

// Recibir parámetros
$termino = isset($_POST['termino']) ? $_POST['termino'] : '';
$limite = isset($_POST['limite']) ? intval($_POST['limite']) : 10;

// Crear modelo y buscar
$objProducto = new productos_productos_modelo();
$filtros = array('buscar' => $termino, 'limite' => $limite);
$resultado = $objProducto->listar($filtros);

// Retornar JSON
header('Content-Type: application/json');
echo json_encode(array(
    'success' => true,
    'total' => $resultado['totalRegistros'],
    'productos' => $resultado['registros']
));
?>
```

#### Paso 2: Registrar en `sistema_ajax.php`

```php
<?php
include("configuracion/globales.php");

@$paramtro = $_POST['parametro'];

// Endpoints existentes
if($paramtro == 'listaGestiones'){
    require_once("modulos/sistema/PHP/ajax/select_modulosGestion.php");
}

if($paramtro == 'listaPermisos'){
    require_once("modulos/sistema/PHP/ajax/select_gestionPermisos.php");
}

// Nuevo endpoint
if($paramtro == 'buscarProductos'){
    require_once("modulos/productos/PHP/ajax/productos_buscar_ajax.php");
}
?>
```

#### Paso 3: Llamar desde JavaScript

```javascript
function buscarProductos() {
    var termino = $('#txtBusqueda').val();
    
    $.ajax({
        url: 'sistema_ajax.php',
        type: 'POST',
        dataType: 'json',
        data: {
            parametro: 'buscarProductos',
            termino: termino,
            limite: 20
        },
        success: function(respuesta) {
            if(respuesta.success) {
                console.log('Total encontrados:', respuesta.total);
                
                // Renderizar productos
                var html = '';
                $.each(respuesta.productos, function(i, producto) {
                    html += '<div class="producto">';
                    html += '<h4>' + producto.nombre + '</h4>';
                    html += '<p>Precio: $' + producto.precio + '</p>';
                    html += '</div>';
                });
                $('#resultados').html(html);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            alert('Error al buscar productos');
        }
    });
}
```

---

## 🔌 Web Services

### ¿Qué son Web Services?

Los **Web Services** permiten la comunicación entre sistemas diferentes a través de protocolos estándar (HTTP, SOAP, REST).

### Archivo Principal: `sistema_ws.php`

**Ubicación:** `/sistema_ws.php`

**Propósito:** Punto de entrada para Web Services con autenticación.

**Código:**
```php
<?php
// Configurar parámetros para Web Service
$_POST["txtNombre"] = "admin";
$_POST["passClave"] = "admin";
$_POST["modulo"] = "sistema";
$_POST["gestion"] = "sistema";
$_POST["accion"] = "moduloActivar";
$_POST["idRegistro"] = "1";
$_POST["txtMotivo"] = "activado por ws";
$_POST["idiona"] = "es";
$_POST["codigoTransaccion"] = "ywEQ7u7k4url3UVG6Pj1RiQjmco8tOY2";
$_POST["WEBSERVICES"] = TRUE;

// Cargar modelo de usuarios para autenticación
include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
$objUsuario = new sistema_usuarios_modelo();

// Array de usuario por defecto
$usuario = array(
    "idRegistro"    => "0",
    "nombre"        => "0",
    "mail"          => "0",
    "idCategoria"   => "0",
    "motivo"        => "0",
    "idEstado"      => "0",
    "descripcion"   => "0",
    "clave"         => "0",
    "imagen"        => "0",
    "idLogin"       => "",
    "fechaLogin"    => "",
    "horaLogin"     => "",
    "tipoLogin"     => ""
);

// Recibir credenciales
$usuario['nombre'] = '';
$usuario['clave'] = '';

if(isset($_POST["txtNombre"])){
    $usuario['nombre'] = $_POST["txtNombre"];
}
if(isset($_POST["passClave"])){
    $usuario['clave'] = $_POST["passClave"];
}

// Recibir parámetros de la acción
@$MODULO = $_POST['modulo'];
@$GESTION = $_POST['gestion'];
@$ACCION = $_POST["accion"];

// Autenticar usuario
if($usuario['nombre'] != '' && $usuario['clave'] != ''){
    $objUsuario->constructor($usuario);
    $login = $objUsuario->loginUsuario();
    
    if($login == TRUE){
        // Cargar entrada del módulo para procesamiento
        $rutaControladorModulo = "modulos/".$MODULO."/PHP/entradas/".$MODULO."_".$GESTION."_entrada.php";
        include("$rutaControladorModulo");
    }
}
?>
```

**Flujo de Web Services:**
1. ✅ Recibe credenciales y parámetros
2. ✅ Autentica usuario contra la base de datos
3. ✅ Si es válido, carga el archivo de entrada del módulo
4. ✅ Ejecuta la acción solicitada
5. ✅ Retorna respuesta (XML/JSON)

---

### Interface de Web Services: `ws.php`

**Ubicación:** `/ws.php`

**Propósito:** Interface genérica para Web Services (puede adaptarse a SOAP o REST).

**Estado:** Archivo base para implementación personalizada.

**Uso típico:**
```php
<?php
/**
 * Web Service Interface
 * 
 * Este archivo puede adaptarse para:
 * - SOAP: Usar SoapServer de PHP
 * - REST: Manejar métodos HTTP (GET, POST, PUT, DELETE)
 * - XML-RPC: Usar xmlrpc_encode/decode
 */

// Detectar tipo de petición
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Manejar petición GET
        handleGet();
        break;
    case 'POST':
        // Manejar petición POST
        handlePost();
        break;
    case 'PUT':
        // Manejar petición PUT
        handlePut();
        break;
    case 'DELETE':
        // Manejar petición DELETE
        handleDelete();
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
}

function handlePost() {
    // Obtener datos del request
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validar autenticación
    // Ejecutar acción
    // Retornar respuesta
    
    header('Content-Type: application/json');
    echo json_encode(array(
        'success' => true,
        'message' => 'Operación exitosa'
    ));
}
?>
```

---

## 🔐 Sistema de Transacciones

### ¿Qué es una Transacción?

Una **transacción** es un registro único que rastrea cada operación importante realizada por un usuario en el sistema.

### Modelo: `sistema_usuariosTransacciones_modelo.php`

**Ubicación:** `modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php`

**Propiedades:**

| Propiedad | Descripción |
|-----------|-------------|
| `$idTransaccion` | ID único de la transacción |
| `$codigo` | Código único para evitar duplicados |
| `$idUsuario` | Usuario que realizó la acción |
| `$idModulo` | Módulo donde se realizó |
| `$idGestion` | Gestión ejecutada |
| `$idAccion` | Acción específica |
| `$idEstado` | Estado de la transacción |
| `$detalle` | Detalle/mensaje de la operación |

---

### Generar Código de Transacción

**Método:** `generarCodigo()`

```php
<?php
$objTransaccion = new sistema_usuariosTransacciones_modelo();
$codigoUnico = $objTransaccion->generarCodigo();

// Ejemplo de código generado: "ywEQ7u7k4url3UVG6Pj1RiQjmco8tOY2"
?>
```

**Propósito del código:**
- ✅ Identificador único para cada operación
- ✅ Previene transacciones duplicadas
- ✅ Permite trazabilidad completa

---

### Registrar Transacción

**Método:** `ingresarTransaccion()`

```php
<?php
// En el controlador
$this->objTransaccion = new sistema_usuariosTransacciones_modelo();

// Registrar inicio de transacción
$this->objTransaccion->constructor($this->idUsuario);
$respuesta = $this->objTransaccion->ingresarTransaccion(
    $this->modulo,           // Ej: 'sistema'
    $this->gestion,          // Ej: 'usuarios'
    $this->accion,           // Ej: 'usuarioGuardar'
    $this->codigoTransaccion // Código único
);

// $respuesta contiene código de resultado
// 1009 = Transacción ya existe
// 1001 = Error en registro
// Otro = ID de transacción creada
?>
```

---

### Finalizar Transacción

**Método:** `finalizarTransaccion()`

```php
<?php
// Finalizar transacción con resultado
$this->objTransaccion->finalizarTransaccion(
    $this->codigoTransaccion,  // Código de transacción
    $this->mensaje,            // Mensaje detallado
    $this->respuesta           // Código de respuesta de la acción
);
?>
```

**Estados de transacción:**

| Estado | Código | Descripción |
|--------|--------|-------------|
| **En proceso** | 11 | Transacción iniciada, no completada |
| **Completada** | 12 | Transacción exitosa |
| **Error** | 13 | Transacción falló |
| **Cancelada** | 14 | Transacción cancelada |

---

### Ejemplo Completo en Controlador

```php
<?php
class sistema_usuarios_controlador extends sistema_sistema_controlador {
    
    public function accion_usuarioIngresar() {
        // Validar datos
        if(!isset($this->arrayDatos['nombre']) || $this->arrayDatos['nombre'] == "") {
            $this->respuesta = '1003'; // Error: Datos incompletos
            $this->renderFormularios();
            return;
        }
        
        // Crear modelo de usuario
        $objUsuario = new sistema_usuarios_modelo();
        $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
        
        // Registrar transacción
        $this->objTransaccion->constructor($this->idUsuario);
        $transaccionId = $this->objTransaccion->ingresarTransaccion(
            $this->modulo,
            $this->gestion,
            $this->accion,
            $this->codigoTransaccion
        );
        
        // Ejecutar acción
        $this->respuesta = $objUsuario->ingresar();
        
        // Finalizar transacción
        $this->objTransaccion->finalizarTransaccion(
            $this->codigoTransaccion,
            "Usuario ingresado correctamente",
            $this->respuesta
        );
        
        // Renderizar formulario
        $this->renderFormularios();
    }
}
?>
```

---

## 📊 Formatos de Respuesta

### Respuestas AJAX

#### HTML (para selects dinámicos)
```html
<option value='1'>Usuarios</option>
<option value='2'>Permisos</option>
```

#### JSON (para datos estructurados)
```json
{
    "success": true,
    "total": 50,
    "productos": [
        {
            "id": 1,
            "nombre": "Producto A",
            "precio": 99.99
        }
    ]
}
```

#### JSON de Error
```json
{
    "success": false,
    "error": {
        "code": "1004",
        "message": "Clave incorrecta"
    }
}
```

---

### Respuestas Web Services

#### XML
```xml
<?xml version="1.0" encoding="UTF-8"?>
<respuesta>
    <success>true</success>
    <codigo>1000</codigo>
    <mensaje>Operación exitosa</mensaje>
    <datos>
        <usuario>
            <id>5</id>
            <nombre>mulitaAdmin</nombre>
            <mail>admin@openmulita.com</mail>
        </usuario>
    </datos>
</respuesta>
```

#### JSON
```json
{
    "success": true,
    "codigo": "1000",
    "mensaje": "Operación exitosa",
    "datos": {
        "usuario": {
            "id": 5,
            "nombre": "mulitaAdmin",
            "mail": "admin@openmulita.com"
        }
    }
}
```

---

## 🔒 Seguridad en AJAX y Web Services

### Validaciones Recomendadas

#### 1. Verificar Sesión en AJAX
```php
<?php
// sistema_ajax.php
include("configuracion/globales.php");

// Verificar que el usuario esté logueado
if(!isset($_SESSION['UID']) || $_SESSION['UID'] == '') {
    header('Content-Type: application/json');
    echo json_encode(array(
        'success' => false,
        'error' => 'Sesión expirada'
    ));
    exit;
}

// Continuar con el procesamiento...
?>
```

#### 2. Validar Permisos
```php
<?php
// En el endpoint AJAX
require_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");

$objPermiso = new sistema_permisos_modelo();
$tienePermiso = $objPermiso->validarPermisoUsuario(
    $_SESSION['UID'],
    $modulo,
    $gestion,
    $accion
);

if($tienePermiso != 1000) {
    echo json_encode(array(
        'success' => false,
        'error' => 'No tiene permisos para realizar esta acción'
    ));
    exit;
}
?>
```

#### 3. Sanitizar Entradas
```php
<?php
// Sanitizar parámetros
$termino = isset($_POST['termino']) ? trim($_POST['termino']) : '';
$termino = htmlspecialchars($termino, ENT_QUOTES, 'UTF-8');
$termino = strip_tags($termino);

// Validar que no sea inyección SQL
if(preg_match('/[\';]/', $termino)) {
    echo json_encode(array(
        'success' => false,
        'error' => 'Parámetros inválidos'
    ));
    exit;
}
?>
```

#### 4. Usar Tokens CSRF
```javascript
// En el frontend
var csrfToken = $('meta[name="csrf-token"]').attr('content');

$.ajax({
    url: 'sistema_ajax.php',
    type: 'POST',
    data: {
        parametro: 'buscarProductos',
        termino: 'producto',
        csrf_token: csrfToken
    }
});
```

```php
// En el backend
if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(array(
        'success' => false,
        'error' => 'Token CSRF inválido'
    ));
    exit;
}
```

---

## 🛠️ Buenas Prácticas

### Para AJAX

| Práctica | Descripción |
|----------|-------------|
| ✅ **Validar sesión** | Siempre verificar `$_SESSION['UID']` |
| ✅ **Sanitizar datos** | Usar `htmlspecialchars()`, `strip_tags()` |
| ✅ **Retornar JSON** | Para datos estructurados, usar `json_encode()` |
| ✅ **Manejar errores** | Incluir `try-catch` y retornar errores claros |
| ✅ **Rate limiting** | Limitar peticiones por segundo |
| ✅ **Logs** | Registrar peticiones sospechosas |

### Para Web Services

| Práctica | Descripción |
|----------|-------------|
| ✅ **Autenticación** | Validar credenciales siempre |
| ✅ **HTTPS** | Usar SSL/TLS en producción |
| ✅ **Tokens** | Implementar API tokens o OAuth |
| ✅ **Documentación** | Documentar endpoints y parámetros |
| ✅ **Versionado** | Usar versionado en la URL (`/api/v1/`) |
| ✅ **Rate limiting** | Limitar peticiones por IP/usuario |

---

## 📝 Ejemplos de Uso

### Ejemplo 1: Búsqueda en Tiempo Real

```javascript
// Búsqueda de productos mientras el usuario escribe
var timeoutId;

$('#txtBusqueda').on('input', function() {
    var termino = $(this).val();
    
    // Limpiar timeout anterior
    clearTimeout(timeoutId);
    
    // Esperar 300ms antes de buscar
    timeoutId = setTimeout(function() {
        $.ajax({
            url: 'sistema_ajax.php',
            type: 'POST',
            dataType: 'json',
            data: {
                parametro: 'buscarProductos',
                termino: termino
            },
            success: function(respuesta) {
                if(respuesta.success) {
                    renderizarProductos(respuesta.productos);
                }
            }
        });
    }, 300);
});
```

---

### Ejemplo 2: Selects en Cascada

```javascript
// Cuando cambia el módulo, cargar gestiones
$('#selectModulo').on('change', function() {
    var idModulo = $(this).val();
    
    $.ajax({
        url: 'sistema_ajax.php',
        type: 'POST',
        data: {
            parametro: 'listaGestiones',
            idModulo: idModulo
        },
        success: function(respuesta) {
            $('#selectGestion').html(respuesta);
            $('#selectPermiso').html('<option value="">Seleccione gestión primero</option>');
        }
    });
});

// Cuando cambia la gestión, cargar permisos
$('#selectGestion').on('change', function() {
    var idGestion = $(this).val();
    
    $.ajax({
        url: 'sistema_ajax.php',
        type: 'POST',
        data: {
            parametro: 'listaPermisos',
            idGestion: idGestion
        },
        success: function(respuesta) {
            $('#selectPermiso').html(respuesta);
        }
    });
});
```

---

### Ejemplo 3: Web Service para Sistema Externo

```php
<?php
/**
 * Web Service: Crear usuario desde sistema externo
 * 
 * Petición POST a: ws.php
 * Content-Type: application/json
 * 
 * Body:
 * {
 *     "api_key": "tu_api_key",
 *     "accion": "crearUsuario",
 *     "datos": {
 *         "nombre": "juan",
 *         "mail": "juan@ejemplo.com",
 *         "clave": "clave123"
 *     }
 * }
 */

// Obtener JSON del request
$json = file_get_contents('php://input');
$datos = json_decode($json, true);

// Validar API Key
if(!validarApiKey($datos['api_key'])) {
    http_response_code(401);
    echo json_encode(array(
        'success' => false,
        'error' => 'API Key inválida'
    ));
    exit;
}

// Procesar según acción
switch($datos['accion']) {
    case 'crearUsuario':
        $resultado = crearUsuario($datos['datos']);
        break;
    case 'obtenerUsuario':
        $resultado = obtenerUsuario($datos['datos']['id']);
        break;
    default:
        http_response_code(400);
        $resultado = array('success' => false, 'error' => 'Acción no válida');
}

echo json_encode($resultado);

function validarApiKey($apiKey) {
    // Validar contra base de datos o configuración
    return $apiKey === 'tu_api_key_secreta';
}

function crearUsuario($datos) {
    require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
    
    $objUsuario = new sistema_usuarios_modelo();
    $objUsuario->constructor($datos, 1); // 1 = usuario sistema
    
    $resultado = $objUsuario->ingresar();
    
    return array(
        'success' => ($resultado > 0),
        'idUsuario' => $resultado
    );
}
?>
```

---

## 🎯 Próximos Pasos

Ahora que conocés la API y Web Services:

1. 🔐 **[Usuarios y Permisos](09-usuarios.md)** - Gestión de acceso
2. 🗄️ **[Base de Datos](11-base-datos.md)** - Esquema y ORM
3. 🔒 **[Seguridad](12-seguridad.md)** - Buenas prácticas de seguridad

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 💻 Sistema de Módulos | [Ver Módulos](07-modulos.md) |
| 🌐 AJAX Tutorial | [MDN AJAX](https://developer.mozilla.org/es/docs/AJAX) |
| 🔌 REST API | [REST API Best Practices](https://restfulapi.net/) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Sistema de Módulos](07-modulos.md) | **Sección siguiente:** [Usuarios y Permisos](09-usuarios.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
