# 09 - Gestión de Usuarios y Permisos

> Aprendé a gestionar usuarios, autenticación, permisos y control de acceso en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

El sistema de **usuarios y permisos** es uno de los componentes más importantes de openMulita Piloto. Proporciona:

- ✅ Autenticación de usuarios (login/logout)
- ✅ Control de acceso basado en permisos
- ✅ Sistema de "poder" (niveles de acceso)
- ✅ Registro de transacciones (logs de actividad)
- ✅ Gestión de estados de usuario
- ✅ Historial de cambios

### Componentes Principales

| Componente | Archivo | Propósito |
|------------|---------|-----------|
| **Modelo de Usuarios** | `sistema_usuarios_modelo.php` | Gestión completa de usuarios |
| **Modelo de Permisos** | `sistema_permisos_modelo.php` | Validación y asignación de permisos |
| **Modelo de Transacciones** | `sistema_usuariosTransacciones_modelo.php` | Registro de actividad |
| **Controlador de Usuarios** | `sistema_usuarios_controlador.php` | Lógica de negocio de usuarios |
| **Vistas de Usuarios** | `sistema_usuarios_*.php` | Interfaces de gestión |

---

## 👤 Modelo de Usuarios

### Archivo: `sistema_usuarios_modelo.php`

**Ubicación:** `modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php`

**Propiedades del Usuario:**

| Propiedad | Descripción | Ejemplo |
|-----------|-------------|---------|
| `$idUsuario` | ID único del usuario | `5` |
| `$nombre` | Nombre de usuario (login) | `mulitaAdmin` |
| `$mail` | Email del usuario | `admin@openmulita.com` |
| `$clave` | Contraseña encriptada | `abc123...` |
| `$imagen` | Avatar del usuario | `avatar1` |
| `$descripcion` | Descripción/biografía | `Administrador del sistema` |
| `$idEstado` | Estado actual | `2` (Activo) |
| `$motivo` | Motivo del último cambio | `Activación manual` |
| `$idLogin` | ID del último login | `1234` |
| `$fechaLogin` | Fecha del último login | `2026-03-25` |
| `$horaLogin` | Hora del último login | `10:30:00` |
| `$tipoLogin` | Tipo de login | `Entrada`, `Retorno`, `Descanso` |

---

### Constructor del Modelo

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

class sistema_usuarios_modelo extends sistema_sistema_modelo {
    
    protected $idUsuario;
    protected $nombre;
    protected $mail;
    protected $clave;
    protected $imagen;
    protected $descripcion;
    protected $idEstado;
    protected $motivo;
    protected $idLogin;
    protected $fechaLogin;
    protected $horaLogin;
    protected $tipoLogin;
    
    /**
     * Constructor
     * @param array $usuario Datos del usuario
     * @param int $idUsuario ID del usuario que realiza la operación
     */
    public function constructor($usuario, $idUsuario = null) {
        $this->idUsuario    = $this->validarEntrada($usuario, 'idRegistro');
        $this->nombre       = $this->validarEntrada($usuario, 'nombre');
        $this->mail         = $this->validarEntrada($usuario, 'mail');
        $this->clave        = $this->validarEntrada($usuario, 'clave');
        $this->descripcion  = $this->validarEntrada($usuario, 'descripcion');
        $this->idEstado     = $this->validarEntrada($usuario, 'idEstado');
        $this->motivo       = $this->validarEntrada($usuario, 'motivo');
        $this->imagen       = $this->validarEntrada($usuario, 'imagen');
        $this->sisUsuarios  = $idUsuario;
        $this->modelo       = "sistema_usuarios";
        $this->idLogin      = $this->validarEntrada($usuario, 'idLogin');
        $this->fechaLogin   = $this->validarEntrada($usuario, 'fechaLogin');
        $this->horaLogin    = $this->validarEntrada($usuario, 'horaLogin');
        $this->tipoLogin    = $this->validarEntrada($usuario, 'tipoLogin');
    }
}
?>
```

---

### Métodos Principales

#### 1. `cargar($idUsuario)` - Cargar Usuario

**Propósito:** Cargar los datos de un usuario desde la base de datos.

```php
<?php
public function cargar($idUsuario) {
    $sql = "SELECT su_idUsuario,
                   su_nombreUsuario,
                   su_mailUsuario,
                   su_imagenUsuario,
                   su_descripcionUsuario,
                   se_nombreEstado,
                   su_idEstado,
                   su_motivoUsuario,
                   su_claveUsuario
            FROM sistema_usuarios su
            INNER JOIN sistema_estados ON se_idEstado = su_idEstado
            WHERE su_idUsuario = :idUsuario";
    
    $arrayDatos = array('idUsuario' => $idUsuario);
    $listaPdo = $this->traerResultado($sql, $arrayDatos);
    $lista = $listaPdo['registros'];
    
    foreach($lista as $resultado) {
        $this->idUsuario    = $resultado['su_idUsuario'];
        $this->nombre       = $resultado['su_nombreUsuario'];
        $this->mail         = $resultado['su_mailUsuario'];
        $this->descripcion  = $resultado['su_descripcionUsuario'];
        $this->nombreEstado = $resultado['se_nombreEstado'];
        $this->idEstado     = $resultado['su_idEstado'];
        $this->imagen       = $resultado['su_imagenUsuario'];
        $this->motivo       = $resultado['su_motivoUsuario'];
        $this->clave        = $resultado['su_claveUsuario'];
    }
}

// Uso:
$objUsuario = new sistema_usuarios_modelo();
$objUsuario->cargar(5);
echo "Nombre: " . $objUsuario->obtenerNombre();
?>
```

---

#### 2. `ingresar()` - Crear Nuevo Usuario

**Propósito:** Registrar un nuevo usuario en el sistema.

```php
<?php
public function ingresar() {
    $retorno = 0;
    $clave = $this->codificacionClave($this->clave);
    $this->idEstado = 1; // Activo por defecto
    $this->idTipoEdicion = 1;
    
    $sql = "SELECT fun_sistema_usuarios_ingresar(
                :nombre, :mail, :clave, :imagen, :descripcion, 
                :idEstado, :idTipoEdicion, :motivo, :sisUsuarios, 
                'estandar'
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'nombre'        => $this->nombre,
        'mail'          => $this->mail,
        'clave'         => $clave,
        'imagen'        => $this->imagen,
        'descripcion'   => $this->descripcion,
        'idEstado'      => $this->idEstado,
        'idTipoEdicion' => $this->idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}

// Uso:
$datos = array(
    'nombre' => 'juan',
    'mail' => 'juan@ejemplo.com',
    'clave' => 'clave123',
    'descripcion' => 'Usuario nuevo',
    'motivo' => 'Creación de usuario'
);

$objUsuario = new sistema_usuarios_modelo();
$objUsuario->constructor($datos, 1);
$idNuevo = $objUsuario->ingresar();

if($idNuevo > 0) {
    echo "Usuario creado con ID: " . $idNuevo;
}
?>
```

---

#### 3. `guardar()` - Modificar Usuario

**Propósito:** Actualizar los datos de un usuario existente.

```php
<?php
public function guardar() {
    $this->idTipoEdicion = 2;
    
    $sql = "SELECT fun_sistema_usuarios_guardar(
                :idUsuario, :mail, :imagen, :descripcion, 
                :idTipoEdicion, :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idUsuario'     => $this->idUsuario,
        'mail'          => $this->mail,
        'imagen'        => $this->imagen,
        'descripcion'   => $this->descripcion,
        'idTipoEdicion' => $this->idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}

// Uso:
$datos = array(
    'idRegistro' => 5,
    'mail' => 'nuevo@email.com',
    'descripcion' => 'Descripción actualizada',
    'motivo' => 'Actualización de datos'
);

$objUsuario = new sistema_usuarios_modelo();
$objUsuario->constructor($datos, 1);
$resultado = $objUsuario->guardar();
?>
```

---

#### 4. `cambioEstado($estado)` - Cambiar Estado

**Propósito:** Modificar el estado de un usuario (activo, inactivo, bloqueado, etc.).

```php
<?php
public function cambioEstado($estado) {
    $this->idTipoEdicion = 3;
    
    $sql = "SELECT fun_sistema_usuarios_cambioEstado(
                :idUsuario, :idEstado, :idTipoEdicion, 
                :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idUsuario'     => $this->idUsuario,
        'idEstado'      => $estado,
        'idTipoEdicion' => $this->idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}

// Estados disponibles:
// 1 = Pendiente
// 2 = Activo
// 3 = Inactivo
// 4 = Eliminado/Borrado
// 5 = Reactivado
// 6 = Bloqueado (por intentos fallidos)

// Uso: Activar usuario
$datos = array(
    'idRegistro' => 5,
    'motivo' => 'Activación manual'
);

$objUsuario = new sistema_usuarios_modelo();
$objUsuario->constructor($datos, 1);
$resultado = $objUsuario->cambioEstado(2); // 2 = Activo
?>
```

---

#### 5. `cambioClave($claves)` - Cambiar Contraseña

**Propósito:** Modificar la contraseña de un usuario.

```php
<?php
public function cambioClave($claves) {
    // Validar clave anterior
    $validar = $this->validacionClave($claves);
    
    if($validar) {
        // Codificar nueva clave
        $claveNueva = $this->codificacionClave($claves["nueva"]);
        $this->idTipoEdicion = 5;
        
        $sql = "SELECT fun_sistema_usuarios_cambioClave(
                    :idUsuario, :clave, :idTipoEdicion, 
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'idUsuario'     => $this->idUsuario,
            'clave'         => $claveNueva,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    } else {
        $retorno = 1004; // Error: clave anterior incorrecta
    }
    
    return $retorno;
}

// Uso:
$claves = array(
    "anteriror" => "claveVieja123",  // Nota: hay un typo en el código original ("anteriror")
    "nueva" => "claveNueva456"
);

$objUsuario = new sistema_usuarios_modelo();
$objUsuario->cargar(5);
$resultado = $objUsuario->cambioClave($claves);

if($resultado == 1004) {
    echo "La contraseña anterior es incorrecta";
}
?>
```

---

#### 6. `reseteoClave()` - Resetear Contraseña

**Propósito:** Restablecer la contraseña a un valor por defecto.

```php
<?php
public function reseteoClave() {
    $retorno = 0;
    // Clave por defecto: "clave1234"
    $this->clave = "clave1234";
    $this->clave = $this->codificacionClave($this->clave);
    $this->idTipoEdicion = 6;
    
    $sql = "SELECT fun_sistema_usuarios_cambioClave(
                :idUsuario, :clave, :idTipoEdicion, 
                :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idUsuario'     => $this->idUsuario,
        'clave'         => $this->clave,
        'idTipoEdicion' => $this->idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}

// Uso:
$datos = array(
    'idRegistro' => 5,
    'motivo' => 'Reseteo de contraseña por administrador'
);

$objUsuario = new sistema_usuarios_modelo();
$objUsuario->constructor($datos, 1);
$resultado = $objUsuario->reseteoClave();

if($resultado > 0) {
    echo "Contraseña reseteada a: clave1234";
}
?>
```

---

## 🔐 Sistema de Login

### Método: `loginUsuario()`

**Propósito:** Autenticar un usuario en el sistema.

**Código completo:**
```php
<?php
public function loginUsuario() {
    $paso = FALSE;
    
    // Obtener todos los usuarios activos
    $sql = "SELECT su_idUsuario, su_nombreUsuario, su_claveUsuario 
            FROM sistema_usuarios 
            WHERE su_idEstado IN (1, 2, 5)";
    
    $arrayDatos = array();
    $listaPdo = $this->traerResultado($sql, $arrayDatos);
    $lista = $listaPdo['registros'];
    
    foreach($lista as $resultado) {
        $nombre = $resultado['su_nombreUsuario'];
        $clave = $resultado['su_claveUsuario'];
        $UID = $resultado['su_idUsuario'];
        
        // Encriptar la clave ingresada
        $claveEntra = $this->codificacionClave($this->clave);
        $claveEntra = substr($claveEntra, 3, -5);
        $clave = substr($clave, 3, -5);
        
        $hora = date("h:i:s");
        $fecha = date("Y-m-d");
        
        // Validar nombre
        if($this->nombre == $nombre) {
            // Validar contraseña
            if($claveEntra == $clave) {
                // Login exitoso
                $paso = TRUE;
                @session_start();
                $_SESSION['UUSER'] = $this->nombre;
                $_SESSION['UID'] = $UID;
                
                $this->sisUsuarios = $UID;
                
                // Verificar último movimiento
                $sqlUltimo = "SELECT sl_tipoLogin 
                              FROM sistema_login 
                              WHERE sl_idUsuario = $this->sisUsuarios 
                              ORDER BY sl_idLogin DESC LIMIT 1";
                
                $listaPdo = $this->traerResultado($sqlUltimo, array());
                $lista = $listaPdo['registros'];
                
                $tipoLogin = "Entrada";
                if(isset($lista[0][0]) && $lista[0][0] == "Descanso") {
                    $tipoLogin = "Retorno";
                }
                
                // Registrar login exitoso
                $arrayDatos = array(
                    'idUsuario'     => $this->sisUsuarios,
                    'horaLogin'     => $hora,
                    'fechaLogin'    => $fecha,
                    'tipoLogin'     => $tipoLogin,
                    'idEstado'      => 2,
                    'idTipoEdicion' => 1,
                    'motivo'        => "Entrada al sistema por el usuario",
                    'sisUsuarios'   => $this->sisUsuarios
                );
                
            } else {
                // Contraseña incorrecta
                $this->sisUsuarios = $UID;
                $arrayDatos = array(
                    'idUsuario'     => $this->sisUsuarios,
                    'horaLogin'     => $hora,
                    'fechaLogin'    => $fecha,
                    'tipoLogin'     => "Error",
                    'idEstado'      => 2,
                    'idTipoEdicion' => 1,
                    'motivo'        => "Error al loguearse por el usuario",
                    'sisUsuarios'   => $this->sisUsuarios
                );
                
                // Verificar intentos fallidos
                $errores = $this->cantidadErroresUsuarioLogin($this->sisUsuarios);
                
                // Bloquear si hay 3 o más intentos fallidos
                if($errores >= 3) {
                    $this->idUsuario = $UID;
                    $this->motivo = "Errores en el login intento entrar mas de 3 veces con clave incorrecta";
                    $this->cambioEstado(6); // 6 = Bloqueado
                }
            }
            
            // Ejecutar función de registro de login
            $sql = "SELECT fun_sistema_usuarios_login_ingresar(
                        :idUsuario, :horaLogin, :fechaLogin, :tipoLogin, 
                        :idEstado, :idTipoEdicion, :motivo, :sisUsuarios
                    ) AS funcion_retorno";
            
            $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        }
    }
    
    return $paso;
}
?>
```

**Flujo de Login:**
```
1. Usuario ingresa credenciales en form_inicio.php
   ↓
2. index.php recibe POST con txtNombre y passClave
   ↓
3. sistema_usuarios_modelo.loginUsuario()
   - Busca usuario en BD
   - Encripta contraseña ingresada
   - Compara con contraseña almacenada
   ↓
4. Si es correcto:
   - Crea $_SESSION['UID'] y $_SESSION['UUSER']
   - Registra login exitoso en BD
   - Retorna TRUE → incluye sistema.php
   ↓
5. Si es incorrecto:
   - Registra intento fallido
   - Si >= 3 intentos → bloquea usuario (estado 6)
   - Retorna FALSE → muestra error
```

---

### Método: `salidaUsuario($tipoSalida)`

**Propósito:** Registrar la salida de un usuario del sistema.

```php
<?php
public function salidaUsuario($tipoSalida) {
    @session_start();
    $this->sisUsuarios = $_SESSION['UID'];
    
    $hora = date("h:i:s");
    $fecha = date("Y-m-d");
    
    $sql = "SELECT fun_sistema_usuarios_login_ingresar(
                :idUsuario, :horaLogin, :fechaLogin, :tipoLogin, 
                :idEstado, :idTipoEdicion, :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idUsuario'     => $this->sisUsuarios,
        'horaLogin'     => $hora,
        'fechaLogin'    => $fecha,
        'tipoLogin'     => $tipoSalida,  // "Salida" o "Descanso"
        'idEstado'      => 2,
        'idTipoEdicion' => 1,
        'motivo'        => "Salida del sistema por el usuario",
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    
    // Destruir sesión
    $_SESSION['UID'] = '';
    $_SESSION['desarollador'] = '';
    @session_destroy();
    
    return $retorno;
}

// Uso: En index.php
if(isset($_POST["descanso"])){
    $tipoSalida = "Descanso";
} else {
    $tipoSalida = "Salida";
}

$objUsuario->salidaUsuario($tipoSalida);
?>
```

---

### Método: `cantidadErroresUsuarioLogin($idUsuario)`

**Propósito:** Contar intentos fallidos desde el último login exitoso.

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

---

## 🔑 Encriptación de Contraseñas

### Método: `codificacionClave($clave)`

**Propósito:** Encriptar contraseñas usando un algoritmo personalizado.

**⚠️ IMPORTANTE:** Este método usa MD5 + base64, que NO es seguro para estándares modernos. Se recomienda migrar a `password_hash()`.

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

// Ejemplo de resultado:
// Entrada: "admin"
// Salida: "abc...hash_md5...xyz" (38 caracteres)
?>
```

**Proceso de validación:**
```php
// Al guardar:
$claveEncriptada = $this->codificacionClave("admin");
// Resultado: "abc" + md5(base64("admin")) + "xyz"

// Al validar:
$claveIngresada = $this->codificacionClave($claveDelUsuario);
$claveIngresada = substr($claveIngresada, 3, -5);  // Quitar prefijo y sufijo
$claveBD = substr($claveBD, 3, -5);  // Quitar prefijo y sufijo

if($claveIngresada == $claveBD) {
    // Contraseña correcta
}
?>
```

---

### Método: `validacionClave($claves)`

**Propósito:** Validar que la contraseña anterior coincide con la almacenada.

```php
<?php
public function validacionClave($claves) {
    // Cargar usuario actual
    $this->cargar($this->sisUsuarios);
    
    // Extraer hash de la BD (quitar prefijo y sufijo)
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

## 🎯 Sistema de Poder de Usuario

### ¿Qué es el "Poder"?

El **poder** es el nivel de permiso de un usuario en el sistema. Determina qué acciones puede realizar.

### Niveles de Poder

| Nivel | Descripción | Permisos |
|-------|-------------|----------|
| **`desarrollador`** | Acceso total | Todas las acciones sin restricciones |
| **`administrador`** | Acceso administrativo | La mayoría de las acciones |
| **`estandar`** | Acceso básico | Solo acciones asignadas explícitamente |

### Obtener Poder de Usuario

**Método:** `obtenerPoderUsuario($idUsuario)`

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

// Uso:
$objUsuario = new sistema_usuarios_modelo();
$poder = $objUsuario->obtenerPoderUsuario(5);

if($poder == 'desarrollador') {
    echo "Tiene acceso total";
} elseif($poder == 'administrador') {
    echo "Tiene acceso administrativo";
} else {
    echo "Acceso estándar";
}
?>
```

---

### Guardar Poder en Sesión

En `configuracion/globales.php`:

```php
<?php
@$SISUSER = $_SESSION['UID'];

if(!isset($_SESSION['suPoder']) && $SISUSER != '') {
    $objUsuario = new sistema_usuarios_modelo();
    $objUsuario->cargarUsuarioSistema($SISUSER);
    $validar = $objUsuario->obtenerPoderUsuario($SISUSER);
    $_SESSION['suPoder'] = $validar;
}

@$PODER = $_SESSION['suPoder'];
?>
```

---

## 🔒 Sistema de Permisos

### Modelo: `sistema_permisos_modelo.php`

**Ubicación:** `modulos/sistema/PHP/modelos/sistema_permisos_modelo.php`

**Propiedades:**

| Propiedad | Descripción |
|-----------|-------------|
| `$id` | ID de la asociación de permiso |
| `$idUsuario` | Usuario al que se le asigna |
| `$idCategoria` | Categoría de usuario (opcional) |
| `$idModulo` | Módulo al que pertenece |
| `$idGestion` | Gestión dentro del módulo |
| `$idPermiso` | Acción específica (permiso) |
| `$idEstado` | Estado del permiso |
| `$motivo` | Motivo de la asignación |

---

### Método: `validarPermisoUsuario()`

**Propósito:** Verificar si un usuario tiene permiso para realizar una acción.

```php
<?php
public function validarPermisoUsuario($idUsuario, $modulo, $gestion, $accion) {
    // 1000 = tiene permiso
    // Otro = no tiene permiso
    
    // Verificar si es desarrollador (acceso total)
    $poder = $this->obtenerPoderUsuario($idUsuario);
    if($poder == 'desarrollador') {
        return 1000;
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

### Método: `ingresarPermisoUsuario()`

**Propósito:** Asignar un permiso a un usuario.

```php
<?php
public function ingresarPermisoUsuario() {
    $retorno = 0;
    $this->idEstado = 2;  // Activo
    $idTipoEdicion = 1;
    
    $sql = "SELECT fun_sistema_usuarios_permisos_ingresar(
                :idUsuario, :idModulo, :idGestion, :idPermiso, 
                :idEstado, :idTipoEdicion, :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idUsuario'     => $this->idUsuario,
        'idModulo'      => $this->idModulo,
        'idGestion'     => $this->idGestion,
        'idPermiso'     => $this->idPermiso,
        'idEstado'      => $this->idEstado,
        'idTipoEdicion' => $idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}

// Uso:
$permiso = array(
    'idUsuario' => 5,
    'idModulo' => 1,
    'idGestion' => 2,
    'idPermiso' => 3,  // Acción específica
    'motivo' => 'Asignación de permiso'
);

$objPermiso = new sistema_permisos_modelo();
$objPermiso->constructor($permiso, 1);
$resultado = $objPermiso->ingresarPermisoUsuario();
?>
```

---

### Método: `ingresarPermisoCategoria()`

**Propósito:** Asignar permisos a una categoría de usuarios.

```php
<?php
public function ingresarPermisoCategoria() {
    $retorno = 0;
    $this->idEstado = 2;
    $idTipoEdicion = 1;
    
    $sql = "SELECT fun_sistema_usuarios_categorias_permisos_ingresar(
                :idCategoria, :idModulo, :idGestion, :idPermiso, 
                :idEstado, :idTipoEdicion, :motivo, :sisUsuarios
            ) AS funcion_retorno";
    
    $arrayDatos = array(
        'idCategoria'   => $this->idCategoria,
        'idModulo'      => $this->idModulo,
        'idGestion'     => $this->idGestion,
        'idPermiso'     => $this->idPermiso,
        'idEstado'      => $this->idEstado,
        'idTipoEdicion' => $idTipoEdicion,
        'motivo'        => $this->motivo,
        'sisUsuarios'   => $this->sisUsuarios
    );
    
    $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
    return $retorno;
}
?>
```

---

## 📊 Control de Permisos en Controladores

### Método: `controlPermiso($accion)`

**Ubicación:** En `sistema_sistema_controlador.php` (heredado por todos los controladores)

```php
<?php
public function controlPermiso($accion) {
    // Perfil siempre accesible para todos los usuarios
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

// Uso en un controlador:
public function accion_usuarioIngresar() {
    // El método procesar() ya llama a controlPermiso() automáticamente
    // Si llegás acá, es porque tenés permiso
    
    $objUsuario = new sistema_usuarios_modelo();
    $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
    $this->respuesta = $objUsuario->ingresar();
    $this->renderFormularios();
}
?>
```

---

## 📝 Vistas de Usuarios

### Dashboard de Usuarios

**Archivo:** `modulos/sistema/PHP/vistas/sistema_usuarios_dashboard.php`

**Propósito:** Mostrar resumen de usuarios del sistema.

```php
<?php
include("configuracion/globales.php");
include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");

$objUsuario = new sistema_usuarios_modelo();
$total = $objUsuario->totalUsuarios();
?>

<div class="row top_tiles">
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Total Usuarios</span>
        <span class="tile_count_number"><?php echo $total; ?></span>
    </div>
    
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Usuarios Activos</span>
        <span class="tile_count_number"><?php echo $activos; ?></span>
    </div>
    
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Usuarios Inactivos</span>
        <span class="tile_count_number"><?php echo $inactivos; ?></span>
    </div>
    
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Nuevos este Mes</span>
        <span class="tile_count_number"><?php echo $nuevos; ?></span>
    </div>
</div>
?>
```

---

### Tabla de Usuarios

**Archivo:** `modulos/sistema/PHP/vistas/sistema_usuarios_tabla.php`

**Propósito:** Listar usuarios con opciones de gestión.

```php
<?php
include("configuracion/globales.php");
include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");

$objUsuario = new sistema_usuarios_modelo();
$filtros = array();
$lista = $objUsuario->listar($filtros);
?>

<div class="x_panel">
    <div class="x_title">
        <h2>Listado de Usuarios</h2>
        <ul class="nav navbar-right panel_toolbox">
            <li>
                <form method="POST" action="sistema.php">
                    <input type="hidden" name="modulo" value="sistema">
                    <input type="hidden" name="gestion" value="usuarios">
                    <input type="hidden" name="formulario" value="usuarioFicha">
                    <input type="hidden" name="idFicha" value="0">
                    <button class="btn btn-primary">
                        <i class="fa fa-plus"></i> Nuevo
                    </button>
                </form>
            </li>
        </ul>
        <div class="clearfix"></div>
    </div>
    
    <div class="x_content">
        <table class="table table-striped table-bordered" id="datatable-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($lista['registros'] as $usuario): ?>
                <tr>
                    <td><?=$usuario['idRegistro']?></td>
                    <td><?=$usuario['nombre']?></td>
                    <td><?=$usuario['mail']?></td>
                    <td><?=$usuario['descripcion']?></td>
                    <td>
                        <span class="badge badge-<?=($usuario['idEstado']==2)?'success':'secondary'?>">
                            <?=$usuario['estado']?>
                        </span>
                    </td>
                    <td>
                        <!-- Botones de acción -->
                        <form method="POST" action="sistema.php" style="display:inline;">
                            <input type="hidden" name="modulo" value="sistema">
                            <input type="hidden" name="gestion" value="usuarios">
                            <input type="hidden" name="formulario" value="usuarioFicha">
                            <input type="hidden" name="idFicha" value="<?=$usuario['idRegistro']?>">
                            <button class="btn btn-primary btn-sm">
                                <i class="fa fa-edit"></i>
                            </button>
                        </form>
                        
                        <button class="btn btn-success btn-sm" 
                                onclick="modalValidadorClave('usuariosActivar','<?=$usuario['idRegistro']?>','Activar Usuario')">
                            <i class="fa fa-arrow-up"></i>
                        </button>
                        
                        <button class="btn btn-warning btn-sm" 
                                onclick="modalValidadorClave('usuariosDesactivar','<?=$usuario['idRegistro']?>','Desactivar Usuario')">
                            <i class="fa fa-arrow-down"></i>
                        </button>
                        
                        <button class="btn btn-danger btn-sm" 
                                onclick="modalValidadorClave('usuariosBorrar','<?=$usuario['idRegistro']?>','Eliminar Usuario')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#datatable-usuarios').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json"
        }
    });
});
</script>
?>
```

---

## 🎯 Próximos Pasos

Ahora que conocés la gestión de usuarios y permisos:

1. 🛠️ **[CLI mulita](10-cli.md)** - Comandos de línea de comandos
2. 🗄️ **[Base de Datos](11-base-datos.md)** - Esquema y ORM
3. 🔒 **[Seguridad](12-seguridad.md)** - Buenas prácticas avanzadas

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 💻 Sistema de Módulos | [Ver Módulos](07-modulos.md) |
| 🔌 API y Web Services | [Ver API](08-api.md) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [API y Web Services](08-api.md) | **Sección siguiente:** [CLI mulita](10-cli.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
