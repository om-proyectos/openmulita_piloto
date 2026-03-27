# 12 - Seguridad

> Conocé las prácticas de seguridad, validación de datos y protección en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

La seguridad en openMulita Piloto se implementa en múltiples capas:

- ✅ **Autenticación** - Login de usuarios
- ✅ **Control de Acceso** - Permisos y roles
- ✅ **Validación de Datos** - Sanitización de entradas
- ✅ **Encriptación** - Contraseñas cifradas
- ✅ **Sesiones** - Gestión segura de sesiones
- ✅ **Auditoría** - Logs de transacciones
- ✅ **Protección SQL** - Consultas preparadas (PDO)

### Niveles de Seguridad

| Nivel | Descripción | Implementación |
|-------|-------------|----------------|
| **1. Autenticación** | Verificar identidad del usuario | Login con usuario/clave |
| **2. Autorización** | Controlar qué puede hacer | Sistema de permisos |
| **3. Validación** | Sanitizar datos de entrada | `validarPost()`, filtros |
| **4. Encriptación** | Proteger datos sensibles | MD5 + base64 (contraseñas) |
| **5. Auditoría** | Registrar actividades | Transacciones e historial |

---

## 🔐 Autenticación

### Sistema de Login

**Archivo:** `modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php`

**Método:** `loginUsuario()`

```php
<?php
public function loginUsuario() {
    $paso = FALSE;
    
    // Obtener usuarios activos
    $sql = "SELECT su_idUsuario, su_nombreUsuario, su_claveUsuario 
            FROM sistema_usuarios 
            WHERE su_idEstado IN (1, 2, 5)";
    
    // Recorrer usuarios y validar
    foreach($lista as $resultado) {
        $nombre = $resultado['su_nombreUsuario'];
        $clave = $resultado['su_claveUsuario'];
        $UID = $resultado['su_idUsuario'];
        
        // Encriptar clave ingresada
        $claveEntra = $this->codificacionClave($this->clave);
        $claveEntra = substr($claveEntra, 3, -5);
        $clave = substr($clave, 3, -5);
        
        // Validar
        if($this->nombre == $nombre && $claveEntra == $clave) {
            $paso = TRUE;
            @session_start();
            $_SESSION['UUSER'] = $this->nombre;
            $_SESSION['UID'] = $UID;
        }
    }
    
    return $paso;
}
?>
```

**Flujo de autenticación:**
```
1. Usuario ingresa credenciales
   ↓
2. index.php recibe POST
   ↓
3. sistema_usuarios_modelo.loginUsuario()
   - Busca usuario en BD
   - Encripta contraseña
   - Compara hashes
   ↓
4. Si es correcto:
   - Crea $_SESSION['UID']
   - Crea $_SESSION['UUSER']
   - Registra login exitoso
   ↓
5. Si es incorrecto:
   - Registra intento fallido
   - Bloquea si >= 3 intentos
```

---

### Variables de Sesión

**Archivo:** `configuracion/globales.php`

```php
<?php
// Iniciar sesión
@session_start();

// Variables de sesión principales
$_SESSION['UID']           // ID del usuario logueado
$_SESSION['UUSER']         // Nombre de usuario
$_SESSION['suPoder']       // Nivel de permiso (poder)
$_SESSION['desarollador']  // Flag de desarrollador
?>
```

**Valores típicos:**

| Variable | Ejemplo | Descripción |
|----------|---------|-------------|
| `$_SESSION['UID']` | `5` | ID único del usuario |
| `$_SESSION['UUSER']` | `mulitaAdmin` | Nombre de usuario |
| `$_SESSION['suPoder']` | `desarrollador` | Nivel de acceso |
| `$_SESSION['desarollador']` | `''` | Flag especial |

---

### Cierre de Sesión

**Archivo:** `index.php`

```php
<?php
// Registrar salida
$objUsuario->salidaUsuario($tipoSalida);

// Destruir sesión
$_SESSION['UID'] = '';
$_SESSION['desarollador'] = '';
@session_destroy();
?>
```

---

## 🔒 Encriptación de Contraseñas

### Método Actual: `codificacionClave()`

**⚠️ ADVERTENCIA:** Este método usa MD5 + base64, que **NO es seguro** para estándares modernos (2026). Se recomienda migrar a `password_hash()`.

**Archivo:** `modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php`

```php
<?php
protected function codificacionClave($clave) {
    // Generar string aleatorio de 32 caracteres
    $longitud = 32;
    $key = "";
    $pattern = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    $max = strlen($pattern) - 1;
    
    for($i = 0; $i < $longitud; $i++) {
        $key .= $pattern[mt_rand(0, $max)];
    }
    
    // Obtener porciones del string aleatorio
    $alg1 = substr($key, -5);      // Últimos 5 caracteres
    $alg2 = substr($key, 0, -29);  // Primeros 3 caracteres
    
    // Encriptar contraseña
    $clave = base64_encode($clave);
    $clave = md5($clave);
    $clave = $alg2 . "" . $clave . "" . $alg1;
    
    return $clave;
}
?>
```

**Proceso:**
```
1. Generar salt aleatorio de 32 caracteres
2. Extraer prefijo (3 chars) y sufijo (5 chars)
3. Aplicar base64_encode a la contraseña
4. Aplicar md5 al resultado
5. Concatenar: prefijo + hash + sufijo
6. Retornar clave encriptada (38 caracteres)
```

**Ejemplo:**
```
Entrada: "admin"
Salida: "abc" + md5(base64("admin")) + "xyz"
        = "abcwA5db69fc039dcbd2962cb4d28f5891aae193xkM"
```

---

### Validación de Contraseñas

**Método:** `validacionClave($claves)`

```php
<?php
public function validacionClave($claves) {
    // Cargar usuario actual
    $this->cargar($this->sisUsuarios);
    
    // Extraer hash de la BD
    $claveVieja = substr($this->clave, 3, -5);
    
    // Encriptar contraseña ingresada
    $claveAnterior = $this->codificacionClave($claves["anteriror"]);
    $claveAnterior = substr($claveAnterior, 3, -5);
    
    // Comparar
    if($claveVieja == $claveAnterior) {
        return true;
    } else {
        return false;
    }
}
?>
```

---

### 🔥 Recomendación: Migrar a password_hash()

**Código recomendado para futura implementación:**

```php
<?php
// En lugar de codificacionClave():
protected function encriptarClave($clave) {
    // Usar password_hash de PHP (seguro)
    return password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
}

// En lugar de validacionClave():
public function validarClave($claveIngresada) {
    // Usar password_verify de PHP (seguro)
    return password_verify($claveIngresada, $this->clave);
}

// Ejemplo de uso:
$nuevaClave = $this->encriptarClave("miContraseña123");
// Guarda $nuevaClave en la BD

// Para validar:
if($this->validarClave("miContraseña123")) {
    echo "Clave correcta";
}
?>
```

**Ventajas de password_hash():**
- ✅ Algoritmo bcrypt (seguro)
- ✅ Salt automático
- ✅ Resistente a ataques de fuerza bruta
- ✅ Estándar de la industria desde PHP 5.5

---

## 🛡️ Validación de Datos

### Función: `validarPost()`

**Archivo:** `modulos/enrutador_general.php`

**Propósito:** Validar y sanitizar parámetros POST.

```php
<?php
function validarPost($clavePost, $defecto = "") {
    // $clavePost: es la clave con la que espero el parámetro
    // $defecto: es el valor por defecto si no viene nada
    
    $retorno = isset($_POST[$clavePost]) ? $_POST[$clavePost] : $defecto;
    return $retorno;
}
?>
```

**Uso en el enrutador:**
```php
<?php
// Validar parámetros POST
$arrayData['id']           = validarPost("id", "");
$arrayData['idRegistro']   = validarPost("idRegistro", "");
$arrayData['nombre']       = validarPost("txtNombre", "");
$arrayData['mail']         = validarPost("txtMail", "");
$arrayData['clave']        = validarPost("passClave", "");
$arrayData['descripcion']  = validarPost("txtDescripcion", "");
$arrayData['idEstado']     = validarPost("txtEstado", "");
?>
```

**Limitaciones:**
- ⚠️ No sanitiza HTML (`htmlspecialchars`)
- ⚠️ No elimina tags (`strip_tags`)
- ⚠️ No valida SQL injection (depende de PDO)

---

### Validación en Modelos

**Método:** `validarEntrada($array, $clave)`

**Archivo:** `modulos/sistema/PHP/modelos/sistema_sistema_modelo.php`

```php
<?php
protected function validarEntrada($array, $clave) {
    if(isset($array[$clave]) && $array[$clave] != "") {
        return $array[$clave];
    }
    return "";
}
?>
```

**Uso en constructor de modelo:**
```php
<?php
public function constructor($usuario, $idUsuario = null) {
    $this->idUsuario  = $this->validarEntrada($usuario, 'idRegistro');
    $this->nombre     = $this->validarEntrada($usuario, 'nombre');
    $this->mail       = $this->validarEntrada($usuario, 'mail');
    $this->clave      = $this->validarEntrada($usuario, 'clave');
    $this->descripcion = $this->validarEntrada($usuario, 'descripcion');
}
?>
```

---

### Validación con Parsley (Frontend)

**Librería:** Parsley.js (incluida en `web/vendors/parsleyjs/`)

**Ejemplo en formulario:**
```html
<form data-parsley-validate>
    <!-- Campo requerido -->
    <input type="text" 
           name="txtNombre" 
           required
           data-parsley-trigger="keyup"
           data-parsley-minlength="3"
           data-parsley-minlength-message="Mínimo 3 caracteres">
    
    <!-- Email válido -->
    <input type="email" 
           name="txtMail" 
           required
           data-parsley-error-message="Email inválido">
    
    <!-- Contraseña con patrón -->
    <input type="password" 
           name="passClave" 
           required
           data-parsley-minlength="6"
           data-parsley-pattern="^[A-Za-z0-9]+$"
           data-parsley-error-message="Mínimo 6 caracteres, solo letras y números">
    
    <!-- Igualdad de campos -->
    <input type="password" 
           name="passClaveConfirm" 
           data-parsley-equalto="#passClave"
           data-parsley-error-message="Las contraseñas no coinciden">
    
    <button type="submit">Enviar</button>
</form>
```

**Validaciones disponibles:**

| Validación | Atributo | Descripción |
|------------|----------|-------------|
| Requerido | `required` | Campo obligatorio |
| Email | `type="email"` | Formato de email válido |
| Longitud mínima | `data-parsley-minlength` | Mínimo de caracteres |
| Longitud máxima | `data-parsley-maxlength` | Máximo de caracteres |
| Pattern | `data-parsley-pattern` | Expresión regular |
| Igualdad | `data-parsley-equalto` | Comparar con otro campo |
| Número | `data-parsley-type="number"` | Valor numérico |
| Rango | `data-parsley-range` | Rango de valores |

---

## 🗄️ Protección SQL

### Consultas Preparadas (PDO)

**Archivo:** `modulos/sistema/PHP/orm/sistema_bases_pdoMysql_modelo.php`

**Método:** `executarSelectPDO()`

```php
<?php
public function executarSelectPDO($servidor, $preparate, $arrayExecute, $idUsuario) {
    $this->conectarPDO($servidor);
    
    // Preparar statement
    $sql = $this->conexion->prepare($preparate);
    
    // Ejecutar con parámetros
    $sql->execute($arrayExecute);
    
    $this->listaRegistros = $sql->fetchAll();
    $this->totalRegistros = $sql->rowCount();
    $this->conexion = null;
    
    return;
}
?>
```

**Ejemplo de uso seguro:**
```php
<?php
// ❌ INCORRECTO (vulnerable a SQL injection)
$sql = "SELECT * FROM usuarios WHERE nombre = '" . $_POST['nombre'] . "'";

// ✅ CORRECTO (usando parámetros preparados)
$sql = "SELECT * FROM usuarios WHERE nombre = :nombre";
$arrayDatos = array('nombre' => $_POST['nombre']);
$objBase->executarSelectPDO("produccion", $sql, $arrayDatos, $idUsuario);
?>
```

**Ventajas de PDO:**
- ✅ Previene SQL injection
- ✅ Separa SQL de datos
- ✅ Soporta múltiples motores
- ✅ Manejo de errores con excepciones

---

## 📊 Control de Acceso

### Sistema de Permisos

**Archivo:** `modulos/sistema/PHP/modelos/sistema_permisos_modelo.php`

**Método:** `validarPermisoUsuario()`

```php
<?php
public function validarPermisoUsuario($idUsuario, $modulo, $gestion, $accion) {
    // Verificar si es desarrollador (acceso total)
    $poder = $this->obtenerPoderUsuario($idUsuario);
    if($poder == 'desarrollador') {
        return 1000;  // Tiene permiso
    }
    
    // Buscar permiso específico en BD
    $sql = "SELECT sup_idPermiso 
            FROM sistema_usuarios_permisos sup
            INNER JOIN sistema_modulos sm ON sm_idModulo = sup_idModulo
            INNER JOIN sistema_gestiones sg ON sg_idGestion = sup_idGestion
            INNER JOIN sistema_acciones sa ON sa_idAccion = sup_idPermiso
            WHERE sup_idUsuario = :idUsuario
              AND sm_parametroModulo = :modulo
              AND sg_parametroGestion = :gestion
              AND sa_parametroAccion = :accion
              AND sup_idEstado = 2";
    
    $arrayDatos = array(
        'idUsuario' => $idUsuario,
        'modulo' => $modulo,
        'gestion' => $gestion,
        'accion' => $accion
    );
    
    $listaPdo = $this->traerResultado($sql, $arrayDatos);
    
    if($listaPdo['totalRegistros'] > 0) {
        return 1000;  // Tiene permiso
    } else {
        return 1001;  // No tiene permiso
    }
}
?>
```

---

### Control en Controladores

**Método:** `controlPermiso($accion)`

**Archivo:** `modulos/sistema/PHP/controladores/sistema_sistema_controlador.php`

```php
<?php
public function controlPermiso($accion) {
    // Perfil siempre accesible para todos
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
?>
```

**Uso automático en `procesar()`:**
```php
<?php
public function procesar() {
    // Determinar método a ejecutar
    $metodo = "accion_" . $this->formulario;
    
    if(method_exists(get_class($this), $metodo)) {
        // Controlar permisos antes de ejecutar
        if($this->controlPermiso($pemiso)) {
            // Tiene permiso → ejecutar acción
            $this->respuesta = $this->$metodo();
        } else {
            // No tiene permiso → error 1002
            $this->respuesta = '1002';
        }
    }
}
?>
```

---

### Niveles de Poder

**Tabla:** `sistema_usuarios` → Columna `su_poder`

| Nivel | Descripción | Permisos |
|-------|-------------|----------|
| `desarrollador` | Acceso total | Todas las acciones sin restricciones |
| `administrador` | Acceso administrativo | La mayoría de las acciones |
| `estandar` | Acceso básico | Solo acciones asignadas explícitamente |
| `tester` | Acceso de prueba | Limitado a testing |

**Obtener poder de usuario:**
```php
<?php
public function obtenerPoderUsuario($idUsuario) {
    $sql = "SELECT su_poder 
            FROM sistema_usuarios 
            WHERE su_idUsuario = :idUsuario";
    
    $arrayDatos = array('idUsuario' => $idUsuario);
    $listaPdo = $this->traerResultado($sql, $arrayDatos);
    $respuesta = $listaPdo['registros'];
    $retorno = $respuesta[0][0];
    
    return $retorno;
}
?>
```

---

## 🔒 Headers de Seguridad

### Configuración en globales.php

**Archivo:** `configuracion/globales.php`

```php
<?php
// Headers de seguridad
@header('Cache-Control: no cache');           // No cachear
@session_cache_limiter('private_no_expire');  // Caché de sesión privada

// Iniciar sesión
if(!isset($_SESSION)) {
    @session_start();
}
?>
```

**Headers recomendados para producción:**
```php
<?php
// Prevenir clickjacking
header('X-Frame-Options: DENY');

// Prevenir MIME sniffing
header('X-Content-Type-Options: nosniff');

// XSS Protection
header('X-XSS-Protection: 1; mode=block');

// HTTPS estricto (si usás SSL)
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// Content Security Policy
header("Content-Security-Policy: default-src 'self'");
?>
```

---

## 📝 Auditoría y Logs

### Sistema de Transacciones

**Archivo:** `modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php`

**Propósito:** Registrar cada operación importante del usuario.

**Método:** `ingresarTransaccion()`

```php
<?php
public function ingresarTransaccion($parModulo, $parGestion, $parAccion, $codigoTransaccion) {
    $retorno = 0;
    
    // Cargar parámetros (obtener IDs de módulo, gestión, acción)
    $this->cargarParametros($parModulo, $parGestion, $parAccion);
    
    $this->idEstado = 11;  // Iniciado
    $this->detalle = 'No se continuo con el proceso';
    $this->codigo = $codigoTransaccion;
    
    try {
        // Verificar que el código no exista
        $sqlCodigo = "SELECT stu_codigoTransaccion
                      FROM sistema_usuarios_transaccion
                      WHERE stu_codigoTransaccion = :codigo";
        
        $arrayDatos = array('codigo' => $this->codigo);
        $resultado = $this->traerResultado($sqlCodigo, $arrayDatos);
        
        if($resultado['totalRegistros'] == 0) {
            // Insertar transacción
            $sql = "SELECT fun_sistema_usuarios_transaccion_ingresar(
                        :idUsuario, :codigo, :idModulo, :idGestion, 
                        :idAccion, :idRegistros, :idEstado, :detalle
                    ) AS funcion_retorno";
            
            $arrayDatos = array(
                'idUsuario' => $this->idUsuario,
                'codigo' => $this->codigo,
                'idModulo' => $this->idModulo,
                'idGestion' => $this->idGestion,
                'idAccion' => $this->idAccion,
                'idRegistros' => $this->idRegistros,
                'idEstado' => $this->idEstado,
                'detalle' => $this->detalle
            );
            
            $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        } else {
            $retorno = "1009";  // Código duplicado
        }
    } catch(PDOException $e) {
        $retorno = "1001";  // Error
    }
    
    return $retorno;
}
?>
```

---

### Finalizar Transacción

**Método:** `finalizarTransaccion()`

```php
<?php
public function finalizarTransaccion($codigoTransaccion, $detalle, $respuesta) {
    // Actualizar estado de transacción
    $this->idEstado = 14;  // Finalizado
    $this->detalle = $detalle;
    
    $sql = "UPDATE sistema_usuarios_transaccion 
            SET stu_idEstado = :idEstado,
                stu_detalle = :detalle,
                stu_fechaEdicion = NOW(),
                stu_idUsuarioEdito = :idUsuario
            WHERE stu_codigoTransaccion = :codigo";
    
    $arrayDatos = array(
        'idEstado' => $this->idEstado,
        'detalle' => $detalle,
        'idUsuario' => $this->idUsuario,
        'codigo' => $codigoTransaccion
    );
    
    $this->ejecutarFuncion($sql, $arrayDatos);
}
?>
```

---

### Historial de Cambios

**Tabla:** `sistema_historial`

**Propósito:** Registrar cambios en registros para auditoría.

**Estructura:**
```sql
CREATE TABLE `sistema_historial` (
  `sh_idHistorial` int(10) NOT NULL AUTO_INCREMENT,
  `sh_idRegistro` int(10) NOT NULL,
  `sh_nombreTabla` varchar(50) NOT NULL,
  `sh_idUsuario` int(10) NOT NULL,
  `sh_idTipoEdicion` int(3) NOT NULL,
  `sh_fechaIngreso` datetime NOT NULL,
  `sh_valorRegistro` text,
  `sh_idEstado` int(3) NOT NULL,
  PRIMARY KEY (`sh_idHistorial`)
);
```

**Campos:**
- `sh_idRegistro` → ID del registro modificado
- `sh_nombreTabla` → Tabla afectada (ej: `sistema_usuarios`)
- `sh_idUsuario` → Usuario que realizó el cambio
- `sh_idTipoEdicion` → Tipo de edición (Alta, Modificación, etc.)
- `sh_valorRegistro` → Valores anteriores del registro (JSON o serializado)

---

## 🔐 Bloqueo por Intentos Fallidos

### Método: `cantidadErroresUsuarioLogin()`

**Archivo:** `modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php`

```php
<?php
public function cantidadErroresUsuarioLogin($idUsuario) {
    $sql = "SELECT COUNT(sl_idLogin) 
            FROM sistema_login
            WHERE sl_idUsuario = :idUsuario
              AND sl_tipoLogin = 'Error'
              AND sl_fechaIngreso >= (
                  SELECT sl_fechaIngreso 
                  FROM sistema_login
                  WHERE sl_idUsuario = :idUsuarioDos
                    AND sl_tipoLogin = 'Entrada'
                  ORDER BY sl_fechaIngreso DESC 
                  LIMIT 1
              )";
    
    $arrayDatos = array(
        'idUsuario' => $idUsuario,
        'idUsuarioDos' => $idUsuario
    );
    
    $listaPdo = $this->traerResultado($sql, $arrayDatos);
    $respuesta = $listaPdo['registros'];
    $retorno = $respuesta[0][0];
    
    return $retorno;
}
?>
```

**Uso en login:**
```php
<?php
// Si la contraseña es incorrecta
$errores = $this->cantidadErroresUsuarioLogin($this->sisUsuarios);

// Bloquear si hay 3 o más intentos fallidos
if($errores >= 3) {
    $this->idUsuario = $UID;
    $this->motivo = "Errores en el login intento entrar mas de 3 veces con clave incorrecta";
    $this->cambioEstado(6);  // 6 = Bloqueado
}
?>
```

---

## 🛡️ Buenas Prácticas de Seguridad

### Para Desarrollo

| Práctica | Descripción | Implementación |
|----------|-------------|----------------|
| ✅ **Validar siempre** | Nunca confiar en datos del usuario | `validarPost()`, filtros |
| ✅ **Usar consultas preparadas** | Prevenir SQL injection | PDO con parámetros |
| ✅ **Sanitizar output** | Prevenir XSS | `htmlspecialchars()` |
| ✅ **Verificar permisos** | Controlar acceso | `controlPermiso()` |
| ✅ **Registrar actividades** | Auditoría | Transacciones |
| ✅ **Usar HTTPS** | Encriptar tráfico | SSL/TLS en producción |
| ✅ **Cambiar credenciales** | Post-instalación | Cambiar admin/admin |

### Para Producción

| Práctica | Descripción |
|----------|-------------|
| 🔒 **Eliminar instalador** | Borrar `/_instalador/` después de instalar |
| 🔒 **Configurar HTTPS** | Usar SSL/TLS obligatorio |
| 🔒 **Ocultar errores PHP** | `display_errors = Off` |
| 🔒 **Restringir acceso** | Firewall, .htaccess |
| 🔒 **Backup automático** | Copias de seguridad periódicas |
| 🔒 **Actualizar PHP** | Mantener versión estable |
| 🔒 **Monitorear logs** | Revisar logs de acceso y errores |

---

## ⚠️ Vulnerabilidades Conocidas

### 1. Encriptación Débil (MD5)

**Problema:**
```php
$clave = md5(base64_encode($clave));
```

**Riesgo:** MD5 es vulnerable a colisiones y fuerza bruta.

**Solución:**
```php
$clave = password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
```

---

### 2. Falta de Sanitización HTML

**Problema:**
```php
$nombre = validarPost("txtNombre", "");
// No sanitiza HTML o scripts
```

**Riesgo:** XSS (Cross-Site Scripting)

**Solución:**
```php
$nombre = htmlspecialchars(validarPost("txtNombre", ""), ENT_QUOTES, 'UTF-8');
```

---

### 3. Sessions sin Regeneración

**Problema:**
```php
@session_start();
// No regenera ID de sesión
```

**Riesgo:** Session fixation

**Solución:**
```php
@session_start();
session_regenerate_id(true);
```

---

### 4. Errores Silenciados

**Problema:**
```php
@session_start();
@header('Cache-Control: no cache');
```

**Riesgo:** Dificulta debugging y puede ocultar problemas.

**Solución:**
```php
// En desarrollo: mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// En producción: loguear errores
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
```

---

## 🎯 Próximos Pasos

Ahora que conocés la seguridad:

1. 🛠️ **[Desarrollo y Extensión](13-desarrollo.md)** - Añadir funcionalidades seguras
2. 📑 **[Anexos](14-anexos.md)** - Glosario y referencias
3. 📖 [README Principal](../README.md) - Volver al inicio

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 OWASP Top 10 | [owasp.org](https://owasp.org/www-project-top-ten/) |
| 🔐 password_hash | [PHP manual](https://www.php.net/manual/es/function.password-hash.php) |
| 🛡️ Seguridad en PHP | [PHP Security Manual](https://phptherightway.com/pages/Security.html) |
| 🗄️ PDO | [Documentación oficial](https://www.php.net/manual/es/book.pdo.php) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Base de Datos](11-base-datos.md) | **Sección siguiente:** [Desarrollo y Extensión](13-desarrollo.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
