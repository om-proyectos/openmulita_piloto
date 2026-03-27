# 11 - Base de Datos

> Conocé el esquema de base de datos, el ORM personalizado y las consultas en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

openMulita Piloto utiliza **MySQL** como motor de base de datos relacional, con un **ORM (Object-Relational Mapping) personalizado** escrito en PHP que utiliza **PDO** para las conexiones.

### Componentes Principales

| Componente | Descripción |
|------------|-------------|
| **Motor** | MySQL 5.7+ |
| **ORM** | Personalizado (`sistema_bases_pdoMysql_modelo.php`) |
| **Conexión** | PDO (PHP Data Objects) |
| **Funciones Almacenadas** | Sí (para operaciones CRUD) |
| **Triggers** | Sí (para auditoría y validaciones) |
| **Vistas** | Limitado |
| **Transacciones** | Sí (a nivel de aplicación) |

---

## 🗄️ Esquema de Base de Datos

### Nombre de la Base de Datos

**Por defecto:** `mulita_piloto_basica`

**Configurable en:** `/_instalador/configuracion/configuracion.php`

```php
$basesDatos = [
    "MySQL" => [
        "host" => "127.0.0.1",
        "puerto" => "3306",
        "base" => "mulita_piloto_basica",
        "usuario" => "root",
        "clave" => "ServBay.dev",
    ],
];
```

---

### Tablas del Sistema

El sistema consta de **13 tablas principales**:

| # | Tabla | Propósito | Registros Iniciales |
|---|-------|-----------|---------------------|
| 1 | `sistema_estados` | Estados de registros | 24 estados |
| 2 | `sistema_tipo_edicion` | Tipos de edición | 6 tipos |
| 3 | `sistema_usuarios` | Usuarios del sistema | 4 usuarios |
| 4 | `sistema_modulos` | Módulos del sistema | 1 módulo (Sistema) |
| 5 | `sistema_gestiones` | Gestiones por módulo | 2 gestiones |
| 6 | `sistema_acciones` | Acciones/permisos | ~20 acciones |
| 7 | `sistema_usuarios_categorias` | Categorías de usuarios | - |
| 8 | `sistema_usuarios_asociacion_categorias` | Asociación usuario-categoría | - |
| 9 | `sistema_usuarios_permisos` | Permisos de usuarios | - |
| 10 | `sistema_usuarios_categorias_permisos` | Permisos por categoría | - |
| 11 | `sistema_login` | Logs de login | - |
| 12 | `sistema_usuarios_transaccion` | Transacciones de usuarios | - |
| 13 | `sistema_historial` | Historial de cambios | - |
| 14 | `sistema_codigos_respuestas` | Códigos de respuesta | ~15 códigos |

---

### 1. `sistema_estados`

**Propósito:** Almacena los posibles estados de los registros en el sistema.

**Estructura:**
```sql
CREATE TABLE `sistema_estados` (
  `se_idEstado` int(3) NOT NULL AUTO_INCREMENT,
  `se_nombreEstado` varchar(30) NOT NULL,
  `se_descripcionEstado` text,
  PRIMARY KEY (`se_idEstado`)
);
```

**Estados iniciales:**

| ID | Nombre | Descripción |
|----|--------|-------------|
| 1 | Ingresado | Recién ingresado |
| 2 | Activado | En funcionamiento |
| 3 | Desactivado | Fuera de servicio momentáneo |
| 4 | Borrado | No accesible |
| 5 | Reactivado | Vuelto a funcionar |
| 6 | Cancelado | Proceso cortado |
| 7 | Confirmado | Verificado |
| 8 | Aceptado | Petición aceptada |
| 9 | Rechazado | Petición rechazada |
| 10 | Liberado | Registro liberado |
| 11 | Iniciado | Proceso iniciado |
| 12 | Procesando | En proceso |
| 13 | Completado | Proceso completado |
| 14 | Finalizado | Proceso finalizado |
| 15 | No Pago | Factura no pagada |
| 16 | Pagado | Factura pagada |
| 17 | Cancelado | Registro cancelado |
| 18 | Vencido | Registro vencido |
| 19 | Anulado | Registro anulado |
| 20 | Fallido | Ingreso fallido a BD |
| 21 | Terminado | Proceso terminado |
| 22 | Respondido | Respuesta realizada |
| 23 | Reagendado | Fecha modificada |
| 24 | Realizado | Proceso realizado |

---

### 2. `sistema_tipo_edicion`

**Propósito:** Tipos de operaciones/ediciones que se pueden realizar.

**Estructura:**
```sql
CREATE TABLE `sistema_tipo_edicion` (
  `ste_idTipoEdicion` int(3) NOT NULL AUTO_INCREMENT,
  `ste_nombreTipoEdicion` varchar(30) NOT NULL,
  `ste_descripcion` text,
  PRIMARY KEY (`ste_idTipoEdicion`)
);
```

**Tipos iniciales:**

| ID | Nombre | Descripción |
|----|--------|-------------|
| 1 | Alta | Ingreso de un registro |
| 2 | Actualizacion de Datos | Modificación de datos |
| 3 | Cambio Estado | Cambio de estado |
| 4 | Cambio Clave | Cambio de contraseña (perfil) |
| 5 | Automatica | Proceso automatizado |
| 6 | Reseteo Clave | Asignación de clave por administrador |

---

### 3. `sistema_usuarios`

**Propósito:** Gestión de usuarios del sistema.

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios` (
  `su_idUsuario` int(10) NOT NULL AUTO_INCREMENT,
  `su_nombreUsuario` varchar(30) NOT NULL,
  `su_mailUsuario` varchar(50) NOT NULL,
  `su_claveUsuario` text NOT NULL,
  `su_imagenUsuario` varchar(10) DEFAULT NULL,
  `su_descripcionUsuario` text,
  `su_idEstado` int(3) NOT NULL,
  `su_fechaIngreso` datetime NOT NULL,
  `su_idUsuarioIngreso` int(10) NOT NULL,
  `su_idTipoEdicion` int(3) NOT NULL,
  `su_fechaEdicion` datetime NOT NULL,
  `su_idUsuarioEdito` int(10) NOT NULL,
  `su_motivoUsuario` text,
  `su_poder` enum('desarrollador','administrador','estandar','tester') NOT NULL,
  PRIMARY KEY (`su_idUsuario`),
  KEY `su_idEstado` (`su_idEstado`),
  KEY `su_idTipoEdicion` (`su_idTipoEdicion`),
  CONSTRAINT FOREIGN KEY (`su_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`),
  CONSTRAINT FOREIGN KEY (`su_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`)
);
```

**Usuarios iniciales:**

| ID | Usuario | Email | Rol | Contraseña |
|----|---------|-------|-----|------------|
| 1 | mulitaAdmin | mulAdmin@mulita.com | administrador | admin |
| 2 | mulitaDesa | damisintesis109@gmail.com | desarrollador | admin |
| 3 | mulitaExterno | usuarioExterno@uruerp.com | estandar | admin |
| 4 | admin | admin@mulita.com | administrador | admin |

**Campo `su_poder`:**
- `desarrollador` → Acceso total al sistema
- `administrador` → Acceso administrativo
- `estandar` → Acceso básico
- `tester` → Acceso de prueba

---

### 4. `sistema_modulos`

**Propósito:** Módulos principales del sistema.

**Estructura:**
```sql
CREATE TABLE `sistema_modulos` (
  `sm_idModulo` int(4) NOT NULL AUTO_INCREMENT,
  `sm_nombreModulo` varchar(40) NOT NULL,
  `sm_parametroModulo` varchar(20) NOT NULL,
  `sm_descripcionModulo` text,
  `sm_idEstado` int(3) NOT NULL,
  `sm_fechaIngreso` datetime NOT NULL,
  `sm_idUsuarioIngreso` int(10) DEFAULT NULL,
  `sm_idTipoEdicion` int(3) NOT NULL,
  `sm_fechaEdicion` datetime NOT NULL,
  `sm_idUsuarioEdito` int(10) NOT NULL,
  `sm_motivoModulo` text,
  PRIMARY KEY (`sm_idModulo`),
  CONSTRAINT FOREIGN KEY (`sm_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`),
  CONSTRAINT FOREIGN KEY (`sm_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`)
);
```

**Módulo inicial:**

| ID | Nombre | Parámetro | Descripción |
|----|--------|-----------|-------------|
| 1 | Sistema | sistema | Módulo principal del sistema |

---

### 5. `sistema_gestiones`

**Propósito:** Gestiones dentro de cada módulo.

**Estructura:**
```sql
CREATE TABLE `sistema_gestiones` (
  `sg_idGestion` int(5) NOT NULL AUTO_INCREMENT,
  `sg_nombreGestion` varchar(100) NOT NULL,
  `sg_idModulo` int(4) NOT NULL,
  `sg_parametroGestion` varchar(30) NOT NULL,
  `sg_descripcionGestion` text,
  `sg_idEstado` int(3) NOT NULL,
  `sg_fechaIngreso` datetime NOT NULL,
  `sg_idUsuarioIngreso` int(10) NOT NULL,
  `sg_idTipoEdicion` int(3) NOT NULL,
  `sg_fechaEdicion` datetime NOT NULL,
  `sg_idUsuarioEdito` int(10) NOT NULL,
  `sg_motivoGestion` text,
  PRIMARY KEY (`sg_idGestion`),
  CONSTRAINT FOREIGN KEY (`sg_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`),
  CONSTRAINT FOREIGN KEY (`sg_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`)
);
```

**Gestiones iniciales del módulo Sistema:**
- `sistema` → Gestión general del sistema
- `usuarios` → Gestión de usuarios
- `modulos` → Gestión de módulos
- `gestiones` → Gestión de gestiones
- `acciones` → Gestión de acciones

---

### 6. `sistema_acciones`

**Propósito:** Acciones/permisos disponibles en el sistema.

**Estructura:**
```sql
CREATE TABLE `sistema_acciones` (
  `sa_idAccion` int(5) NOT NULL AUTO_INCREMENT,
  `sa_nombreAccion` varchar(100) NOT NULL,
  `sa_idModulo` int(4) NOT NULL,
  `sa_idGestion` int(5) NOT NULL,
  `sa_parametroAccion` varchar(40) NOT NULL,
  `sa_descripcionAccion` text,
  `sa_idEstado` int(3) DEFAULT NULL,
  `sa_fechaIngreso` datetime DEFAULT NULL,
  `sa_idUsuarioIngreso` int(10) DEFAULT NULL,
  `sa_idTipoEdicion` int(3) DEFAULT NULL,
  `sa_fechaEdicion` datetime DEFAULT NULL,
  `sa_idUsuarioEdito` int(10) DEFAULT NULL,
  `sa_motivoAccion` text,
  PRIMARY KEY (`sa_idAccion`),
  CONSTRAINT FOREIGN KEY (`sa_idGestion`) REFERENCES `sistema_gestiones` (`sg_idGestion`),
  CONSTRAINT FOREIGN KEY (`sa_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`)
);
```

**Acciones iniciales (ejemplos):**

| Acción | Parámetro | Descripción |
|--------|-----------|-------------|
| Listar Módulos | modulosListar | Lista módulos del sistema |
| Ficha del Módulos | moduloFicha | Accede a ficha de módulo |
| Activar Módulos | moduloActivar | Activa módulos |
| Listar Usuarios | usuariosListar | Lista usuarios |
| Ingresar Usuarios | usuariosIngresar | Ingresa nuevo usuario |
| Modificar Usuario | usuariosModificar | Modifica usuario |

---

### 7. `sistema_usuarios_categorias`

**Propósito:** Categorías de usuarios (grupos).

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios_categorias` (
  `suc_idUsuarioCategoria` int(3) NOT NULL AUTO_INCREMENT,
  `suc_nombreUsuarioCategoria` varchar(30) NOT NULL,
  `suc_descripcionUsuarioCategoria` text,
  `suc_idEstado` int(3) NOT NULL,
  `suc_fechaIngreso` datetime NOT NULL,
  `suc_idUsuarioIngreso` int(10) NOT NULL,
  `suc_idTipoEdicion` int(3) NOT NULL,
  `suc_fechaEdicion` datetime NOT NULL,
  `suc_idUsuarioEdito` int(10) NOT NULL,
  `suc_motivoUsuarioCategoria` text,
  PRIMARY KEY (`suc_idUsuarioCategoria`)
);
```

---

### 8. `sistema_usuarios_asociacion_categorias`

**Propósito:** Relaciona usuarios con categorías.

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios_asociacion_categorias` (
  `suac_idUsuarioAsociacionCategoria` int(15) NOT NULL AUTO_INCREMENT,
  `suac_idUsuario` int(10) NOT NULL,
  `suac_idUsuarioCategoria` int(3) NOT NULL,
  `suac_idEstado` int(3) NOT NULL,
  `suac_fechaIngreso` datetime NOT NULL,
  `suac_idUsuarioIngreso` int(10) NOT NULL,
  `suac_idTipoEdicion` int(3) NOT NULL,
  `suac_fechaEdicion` datetime NOT NULL,
  `suac_idUsuarioEdito` int(10) NOT NULL,
  `suac_motivoAsociacion` text,
  PRIMARY KEY (`suac_idUsuarioAsociacionCategoria`),
  CONSTRAINT FOREIGN KEY (`suac_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`),
  CONSTRAINT FOREIGN KEY (`suac_idUsuarioCategoria`) REFERENCES `sistema_usuarios_categorias` (`suc_idUsuarioCategoria`)
);
```

---

### 9. `sistema_usuarios_permisos`

**Propósito:** Permisos asignados a usuarios.

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios_permisos` (
  `sup_idUsuarioPermiso` int(10) NOT NULL AUTO_INCREMENT,
  `sup_idUsuario` int(10) NOT NULL,
  `sup_idModulo` int(4) NOT NULL,
  `sup_idGestion` int(5) NOT NULL,
  `sup_idPermiso` int(5) NOT NULL,
  `sup_idEstado` int(3) NOT NULL,
  `sup_fechaIngreso` datetime NOT NULL,
  `sup_idUsuarioIngreso` int(10) NOT NULL,
  `sup_idTipoEdicion` int(3) NOT NULL,
  `sup_fechaEdicion` datetime NOT NULL,
  `sup_idUsuarioEdito` int(10) NOT NULL,
  `sup_motivoPermiso` text,
  PRIMARY KEY (`sup_idUsuarioPermiso`),
  CONSTRAINT FOREIGN KEY (`sup_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`),
  CONSTRAINT FOREIGN KEY (`sup_idPermiso`) REFERENCES `sistema_acciones` (`sa_idAccion`)
);
```

---

### 10. `sistema_usuarios_categorias_permisos`

**Propósito:** Permisos asignados a categorías de usuarios.

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios_categorias_permisos` (
  `suco_idUsuarioCategoriaPermiso` int(10) NOT NULL AUTO_INCREMENT,
  `suco_idUsuarioCategoria` int(3) NOT NULL,
  `suco_idModulo` int(4) NOT NULL,
  `suco_idGestion` int(5) NOT NULL,
  `suco_idPermiso` int(5) NOT NULL,
  `suco_idEstado` int(3) NOT NULL,
  `suco_fechaIngreso` datetime NOT NULL,
  `suco_idUsuarioIngreso` int(10) NOT NULL,
  `suco_idTipoEdicion` int(3) NOT NULL,
  `suco_fechaEdicion` datetime NOT NULL,
  `suco_idUsuarioEdito` int(10) NOT NULL,
  `suco_motivoPermiso` text,
  PRIMARY KEY (`suco_idUsuarioCategoriaPermiso`)
);
```

---

### 11. `sistema_login`

**Propósito:** Registro de logins (entradas/salidas) de usuarios.

**Estructura:**
```sql
CREATE TABLE `sistema_login` (
  `sl_idLogin` int(10) NOT NULL AUTO_INCREMENT,
  `sl_idUsuario` int(10) NOT NULL,
  `sl_fechaIngreso` datetime NOT NULL,
  `sl_horaIngreso` time NOT NULL,
  `sl_tipoLogin` varchar(20) NOT NULL,
  `sl_idEstado` int(3) NOT NULL,
  `sl_fechaEdicion` datetime NOT NULL,
  `sl_idUsuarioEdito` int(10) NOT NULL,
  `sl_idTipoEdicion` int(3) NOT NULL,
  `sl_motivoLogin` text,
  PRIMARY KEY (`sl_idLogin`),
  CONSTRAINT FOREIGN KEY (`sl_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`)
);
```

**Tipos de login:**
- `Entrada` → Inicio de sesión
- `Salida` → Cierre de sesión
- `Descanso` → Pausa temporal
- `Retorno` → Vuelta de descanso
- `Error` → Intento fallido

---

### 12. `sistema_usuarios_transaccion`

**Propósito:** Registro de transacciones de usuarios (trazabilidad).

**Estructura:**
```sql
CREATE TABLE `sistema_usuarios_transaccion` (
  `stu_idTransaccion` int(10) NOT NULL AUTO_INCREMENT,
  `stu_idUsuario` int(10) NOT NULL,
  `stu_codigoTransaccion` varchar(50) NOT NULL,
  `stu_idModulo` int(4) NOT NULL,
  `stu_idGestion` int(5) NOT NULL,
  `stu_idAccion` int(5) NOT NULL,
  `stu_idRegistro` int(10) DEFAULT NULL,
  `stu_idEstado` int(3) NOT NULL,
  `stu_detalle` text,
  `stu_fechaIngreso` datetime NOT NULL,
  `stu_idUsuarioIngreso` int(10) NOT NULL,
  `stu_idTipoEdicion` int(3) NOT NULL,
  `stu_fechaEdicion` datetime NOT NULL,
  `stu_idUsuarioEdito` int(10) NOT NULL,
  `stu_motivoTransaccion` text,
  PRIMARY KEY (`stu_idTransaccion`),
  CONSTRAINT FOREIGN KEY (`stu_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`)
);
```

**Estados de transacción:**
- 11 → Iniciado
- 12 → Procesando
- 13 → Completado
- 14 → Finalizado

---

### 13. `sistema_historial`

**Propósito:** Historial de cambios de registros (auditoría).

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
  PRIMARY KEY (`sh_idHistorial`),
  CONSTRAINT FOREIGN KEY (`sh_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`),
  CONSTRAINT FOREIGN KEY (`sh_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`)
);
```

---

### 14. `sistema_codigos_respuestas`

**Propósito:** Códigos de respuesta del sistema.

**Estructura:**
```sql
CREATE TABLE `sistema_codigos_respuestas` (
  `scr_idCodigoRespuesta` int(5) NOT NULL,
  `scr_nombreCodigo` varchar(50) NOT NULL,
  `scr_parametroCodigo` varchar(30) NOT NULL,
  `scr_descripcionCodigo` text,
  `scr_tipoCodigo` varchar(20) NOT NULL,
  PRIMARY KEY (`scr_idCodigoRespuesta`)
);
```

**Códigos principales:**

| Código | Nombre | Tipo | Descripción |
|--------|--------|------|-------------|
| 1000 | Transaccion Exitosa | positivo | Operación exitosa |
| 1001 | Transaccion Fallida | negativo | Operación fallida |
| 1002 | Falta Permiso | negativo | Sin permisos |
| 1003 | Registro Duplicado | negativo | Duplicado |
| 1004 | Clave Incorrecta | negativo | Error de clave |
| 1005 | Foto subida correctamente | positivo | Upload exitoso |
| 1006 | No hay foto | negativo | Sin imagen |
| 1007 | Error en subir la foto | negativo | Error upload |
| 1008 | Error Clave | negativo | Validación fallida |
| 1009 | Error en la transacción | negativo | Duplicado transaccional |

---

## 🔗 Diagrama de Relaciones

```
┌─────────────────────┐
│  sistema_estados    │
│  (se_idEstado) PK   │
└─────────────────────┘
         │
         │ (1:N)
         ▼
┌─────────────────────────────────────────┐
│  sistema_usuarios                       │
│  (su_idUsuario) PK                      │
│  (su_idEstado) FK → sistema_estados    │
│  (su_idTipoEdicion) FK → sistema_tipo  │
└─────────────────────────────────────────┘
         │
         │ (1:N)
         ├──────────────────┬──────────────────┬──────────────────┐
         ▼                  ▼                  ▼                  ▼
┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐
│ sistema_modulos │ │ sistema_login   │ │ sistema_permisos│ │ sistema_historial│
└─────────────────┘ └─────────────────┘ └─────────────────┘ └─────────────────┘
         │
         │ (1:N)
         ▼
┌─────────────────┐
│ sistema_gestiones│
└─────────────────┘
         │
         │ (1:N)
         ▼
┌─────────────────┐
│ sistema_acciones │
└─────────────────┘
```

---

## 🛠️ ORM Personalizado

### Jerarquía de Clases

```
sistema_bases_controlador (Base abstracta)
    │
    └── sistema_bases_pdoMysql_modelo (Implementación MySQL PDO)
            │
            └── sistema_sistema_modelo (Modelo base del sistema)
                    │
                    ├── sistema_usuarios_modelo
                    ├── sistema_permisos_modelo
                    ├── sistema_modulos_modelo
                    └── ... (más modelos)
```

---

### Clase: `sistema_bases_pdoMysql_modelo`

**Ubicación:** `modulos/sistema/PHP/orm/sistema_bases_pdoMysql_modelo.php`

**Propiedades:**

| Propiedad | Tipo | Descripción |
|-----------|------|-------------|
| `$conexion` | PDO | Conexión a la base de datos |
| `$respuesta` | mixed | Resultado de función almacenada |
| `$listaRegistros` | array | Lista de registros obtenidos |
| `$totalRegistros` | int | Cantidad total de registros |

---

### Método: `conectarPDO($servidor)`

**Propósito:** Establecer conexión PDO con MySQL.

```php
<?php
protected function conectarPDO($servidor) {
    include('configuracion/configuracion.php');
    
    try {
        if($servidor == "produccion") {
            $this->conexion = new PDO(
                "mysql:host=" . $basesDatos['MySQL']['host'] . 
                ";dbname=" . $basesDatos['MySQL']['base'] . "",
                $basesDatos['MySQL']['usuario'],
                $basesDatos['MySQL']['clave']
            );
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } elseif($servidor == "replica") {
            $this->conexion = new PDO(
                "mysql:host=" . $basesDatos['MySQL']['host'] . 
                ";dbname=" . $basesDatos['MySQL']['base'] . "",
                $basesDatos['MySQL']['usuario'],
                $basesDatos['MySQL']['clave']
            );
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
    } catch(PDOException $e) {
        echo "Fallo Conexion con la base: \n";
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}
?>
```

**Parámetros:**
- `$servidor` → `"produccion"` o `"replica"`

---

### Método: `executarFuncionPDO()`

**Propósito:** Ejecutar funciones almacenadas de MySQL.

```php
<?php
public function executarFuncionPDO($servidor, $preparate, $arrayExecute, $idUsuario) {
    // Verificar si es desarrollador (para debug)
    $codigo = $this->validoDesarollador($idUsuario);
    if($codigo == 1000) {
        echo("\n" . $preparate . "<br>");
        print_r($arrayExecute);
    }
    
    // Conectar y ejecutar
    $this->conectarPDO($servidor);
    $sql = $this->conexion->prepare($preparate);
    $execucion = $sql->execute($arrayExecute);
    $respuesta = $sql->fetchAll();
    $this->conexion = null;
    $this->respuesta = $respuesta[0][0];
    
    return;
}

public function obtenerRespuesta() {
    return $this->respuesta;
}
?>
```

**Ejemplo de uso:**
```php
<?php
$objBase = new sistema_bases_pdoMysql_modelo();

$sql = "SELECT fun_sistema_usuarios_ingresar(
            :nombre, :mail, :clave, :idEstado, :idTipoEdicion, 
            :motivo, :sisUsuarios
        ) AS funcion_retorno";

$arrayDatos = array(
    'nombre' => 'juan',
    'mail' => 'juan@ejemplo.com',
    'clave' => 'clave_encriptada',
    'idEstado' => 1,
    'idTipoEdicion' => 1,
    'motivo' => 'Creación de usuario',
    'sisUsuarios' => 1
);

$objBase->executarFuncionPDO("produccion", $sql, $arrayDatos, 1);
$idNuevo = $objBase->obtenerRespuesta();

echo "Usuario creado con ID: " . $idNuevo;
?>
```

---

### Método: `executarSelectPDO()`

**Propósito:** Ejecutar consultas SELECT.

```php
<?php
public function executarSelectPDO($servidor, $preparate, $arrayExecute, $idUsuario) {
    try {
        // Debug para desarrolladores
        $codigo = $this->validoDesarollador($idUsuario);
        if($codigo == 1000) {
            echo("\n" . $preparate . "<br>");
            print_r($arrayExecute);
        }
        
        // Conectar y ejecutar
        $this->conectarPDO($servidor);
        $sql = $this->conexion->prepare($preparate);
        $sql->execute($arrayExecute);
        
        $this->listaRegistros = $sql->fetchAll();
        $this->totalRegistros = $sql->rowCount();
        $this->conexion = null;
        
        return;
        
    } catch(PDOException $epdo) {
        print_r($servidor);
        print_r($preparate);
        print_r($arrayExecute);
        print_r($idUsuario);
    }
}

public function obtenerListaRegistros() {
    return $this->listaRegistros;
}

public function obtenerTotalRegistros() {
    return $this->totalRegistros;
}
?>
```

**Ejemplo de uso:**
```php
<?php
$objBase = new sistema_bases_pdoMysql_modelo();

$sql = "SELECT su_idUsuario, su_nombreUsuario, su_mailUsuario
        FROM sistema_usuarios
        WHERE su_idEstado = :idEstado";

$arrayDatos = array('idEstado' => 2);

$objBase->executarSelectPDO("produccion", $sql, $arrayDatos, 1);

$registros = $objBase->obtenerListaRegistros();
$total = $objBase->obtenerTotalRegistros();

echo "Total usuarios activos: " . $total . "\n";

foreach($registros as $usuario) {
    echo $usuario['su_nombreUsuario'] . " - " . $usuario['su_mailUsuario'] . "\n";
}
?>
```

---

### Método: `validoDesarollador($idUsuario)`

**Propósito:** Verificar si un usuario es desarrollador (para mostrar debug).

```php
<?php
protected function validoDesarollador($idUsuario) {
    $codigo = 1003;
    
    $sql = "SELECT fun_sistema_usuarios_validarDesarrollador(:idUsuario) 
            AS funcion_retorno";
    $arrayUsuario = array('idUsuario' => $idUsuario);
    
    $this->conectarPDO("produccion");
    $sql = $this->conexion->prepare($sql);
    $execucion = $sql->execute($arrayUsuario);
    $respuesta = $sql->fetchAll();
    $this->conexion = null;
    $respuesta = $respuesta[0][0];
    
    return $respuesta;
}
?>
```

**Retorna:**
- `1000` → Es desarrollador (mostrar debug)
- `1003` → No es desarrollador (ocultar debug)

---

## 📊 Consultas Comunes

### Listar Usuarios Activos

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");

$objUsuario = new sistema_usuarios_modelo();
$filtros = array('estado' => 2);  // 2 = Activo
$lista = $objUsuario->listar($filtros);

foreach($lista['registros'] as $usuario) {
    echo $usuario['nombre'] . " - " . $usuario['mail'] . "\n";
}
?>
```

---

### Contar Total de Usuarios

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");

$objUsuario = new sistema_usuarios_modelo();
$total = $objUsuario->totalUsuarios();

echo "Total de usuarios: " . $total;
?>
```

---

### Obtener Permisos de Usuario

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");

$objPermiso = new sistema_permisos_modelo();
$tienePermiso = $objPermiso->validarPermisoUsuario(
    $idUsuario = 5,
    $modulo = 'sistema',
    $gestion = 'usuarios',
    $accion = 'usuariosIngresar'
);

if($tienePermiso == 1000) {
    echo "Tiene permiso";
} else {
    echo "No tiene permiso";
}
?>
```

---

### Registrar Transacción

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php");

$objTransaccion = new sistema_usuariosTransacciones_modelo();
$objTransaccion->constructor($idUsuario = 5);

$codigoTransaccion = $objTransaccion->generarCodigo();

$respuesta = $objTransaccion->ingresarTransaccion(
    $parModulo = 'sistema',
    $parGestion = 'usuarios',
    $parAccion = 'usuariosIngresar',
    $codigoTransaccion
);

echo "Transacción registrada con ID: " . $respuesta;
?>
```

---

## 🔒 Funciones Almacenadas

El sistema utiliza funciones almacenadas de MySQL para operaciones CRUD.

### Ejemplo: `fun_sistema_usuarios_ingresar`

```sql
DELIMITER $$
CREATE FUNCTION fun_sistema_usuarios_ingresar(
    par_nombre VARCHAR(30),
    par_mail VARCHAR(50),
    par_clave TEXT,
    par_idEstado INT(3),
    par_idTipoEdicion INT(3),
    par_motivo TEXT,
    par_sisUsuarios INT(10)
) RETURNS INT
BEGIN
    DECLARE nuevo_id INT;
    
    INSERT INTO sistema_usuarios (
        su_nombreUsuario,
        su_mailUsuario,
        su_claveUsuario,
        su_idEstado,
        su_fechaIngreso,
        su_idUsuarioIngreso,
        su_idTipoEdicion,
        su_fechaEdicion,
        su_idUsuarioEdito,
        su_motivoUsuario,
        su_poder
    ) VALUES (
        par_nombre,
        par_mail,
        par_clave,
        par_idEstado,
        NOW(),
        par_sisUsuarios,
        par_idTipoEdicion,
        NOW(),
        par_sisUsuarios,
        par_motivo,
        'estandar'
    );
    
    SET nuevo_id = LAST_INSERT_ID();
    
    RETURN nuevo_id;
END$$
DELIMITER ;
```

---

## 🎯 Próximos Pasos

Ahora que conocés la base de datos:

1. 🔒 **[Seguridad](12-seguridad.md)** - Buenas prácticas avanzadas
2. 🛠️ **[Desarrollo y Extensión](13-desarrollo.md)** - Añadir funcionalidades
3. 📑 **[Anexos](14-anexos.md)** - Glosario y referencias

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 🏗️ Arquitectura | [Ver Arquitectura](04-arquitectura.md) |
| 👤 Usuarios | [Ver Usuarios](09-usuarios.md) |
| 🐘 PDO | [Documentación oficial](https://www.php.net/manual/es/book.pdo.php) |
| 🐬 MySQL | [Documentación oficial](https://dev.mysql.com/doc/) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [CLI mulita](10-cli.md) | **Sección siguiente:** [Seguridad](12-seguridad.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
