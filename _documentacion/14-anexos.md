# 14 - Anexos

> Glosario, referencias rápidas y recursos adicionales de openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📖 Glosario de Términos

### A

| Término | Definición |
|---------|------------|
| **Acción** | Operación específica dentro de una gestión que un usuario puede realizar (ej: `usuariosIngresar`, `productoModificar`). Se almacena en `sistema_acciones`. |
| **AJAX** | Asynchronous JavaScript and XML. Técnica para realizar peticiones asíncronas al servidor sin recargar la página completa. |
| **API** | Application Programming Interface. Conjunto de métodos y protocolos que permiten la comunicación entre aplicaciones. |

### B

| Término | Definición |
|---------|------------|
| **Base de Datos** | Sistema de almacenamiento estructurado de datos. openMulita usa MySQL como motor de BD. |

### C

| Término | Definición |
|---------|------------|
| **CLI** | Command Line Interface. Interface de línea de comandos. En openMulita, el script `mulita` es la CLI. |
| **Controlador** | Componente del patrón MVC que maneja la lógica de negocio, recibe datos del usuario, controla permisos y renderiza vistas. |
| **Composer** | Gestor de dependencias para PHP. Usado para instalar librerías externas. |
| **Código de Transacción** | Código único generado para cada operación del usuario, usado para trazabilidad y evitar duplicados. |

### D

| Término | Definición |
|---------|------------|
| **Dashboard** | Panel de control o tablero principal que muestra información resumida y métricas del sistema. |

### E

| Término | Definición |
|---------|------------|
| **Enrutador** | Componente que determina qué controlador y acción ejecutar basado en los parámetros de la petición (`modulo`, `gestion`, `accion`). |
| **Estado** | Condición actual de un registro en el sistema (ej: Activo, Inactivo, Borrado). Se almacena en `sistema_estados`. |

### F

| Término | Definición |
|---------|------------|
| **Función Almacenada** | Procedimiento SQL almacenado en la base de datos que realiza operaciones específicas (ej: `fun_sistema_usuarios_ingresar`). |

### G

| Término | Definición |
|---------|------------|
| **Gestión** | División funcional dentro de un módulo. Por ejemplo, el módulo `sistema` tiene las gestiones `usuarios`, `modulos`, `gestiones`, `acciones`. |

### H

| Término | Definición |
|---------|------------|
| **Historial** | Registro de cambios realizados a un registro, usado para auditoría. Se almacena en `sistema_historial`. |

### L

| Término | Definición |
|---------|------------|
| **Login** | Proceso de autenticación de un usuario en el sistema mediante nombre de usuario y contraseña. |

### M

| Término | Definición |
|---------|------------|
| **Modelo** | Componente del patrón MVC que maneja el acceso a datos, consultas SQL y reglas de negocio relacionadas con la base de datos. |
| **Módulo** | Unidad funcional independiente del sistema que contiene controladores, modelos y vistas relacionados. |
| **MVC** | Modelo-Vista-Controlador. Patrón de arquitectura de software que separa la lógica de negocio (Modelo), la presentación (Vista) y el control (Controlador). |
| **mulita** | Script CLI del sistema que permite instalar el proyecto y levantar el servidor de desarrollo. |

### O

| Término | Definición |
|---------|------------|
| **ORM** | Object-Relational Mapping. Técnica que mapea objetos de programación a tablas de base de datos. openMulita tiene un ORM personalizado. |
| **openMulita** | Nombre del framework. "open" (abierto) + "Mulita" (animal autóctono de Argentina, también conocido como armadillo). |

### P

| Término | Definición |
|---------|------------|
| **PDO** | PHP Data Objects. Capa de abstracción de base de datos en PHP que proporciona una interfaz uniforme para múltiples motores de BD. |
| **Permiso** | Autorización concedida a un usuario o categoría para realizar una acción específica en el sistema. |
| **Poder** | Nivel de acceso de un usuario en el sistema. Valores: `desarrollador`, `administrador`, `estandar`, `tester`. |

### R

| Término | Definición |
|---------|------------|
| **Request** | Petición HTTP enviada al servidor. En openMulita, los requests contienen parámetros como `modulo`, `gestion`, `accion`. |

### S

| Término | Definición |
|---------|------------|
| **Sesión** | Mecanismo para mantener el estado de un usuario a través de múltiples peticiones HTTP. Usa `$_SESSION` en PHP. |

### T

| Término | Definición |
|---------|------------|
| **Transacción** | Registro de una operación realizada por un usuario, usado para trazabilidad y auditoría. Se almacena en `sistema_usuarios_transaccion`. |
| **Trigger** | Disparador de base de datos. Procedimiento SQL que se ejecuta automáticamente ante ciertos eventos (INSERT, UPDATE, DELETE). |
| **Template** | Plantilla de presentación. En openMulita, las plantillas están en `web/templatePHP/` y usan Gentella Admin Template. |

### U

| Término | Definición |
|---------|------------|
| **Usuario** | Entidad que interactúa con el sistema. Tiene credenciales de acceso, permisos y un nivel de poder. Se almacena en `sistema_usuarios`. |

### V

| Término | Definición |
|---------|------------|
| **Vista** | Componente del patrón MVC que maneja la presentación y la interfaz de usuario. Archivos PHP que generan HTML. |
| **Vendor** | Librería o dependencia de terceros. En openMulita, los vendors JavaScript están en `web/vendors/`. |

### W

| Término | Definición |
|---------|------------|
| **Web Service** | Servicio que permite la comunicación entre sistemas a través de protocolos estándar (HTTP, SOAP, REST). |

---

## 📑 Referencias Rápidas

### Estructura de Controlador

```php
<?php
require_once("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
require_once("modulos/[modulo]/PHP/modelos/[modulo]_[modelo]_modelo.php");

class [modulo]_[gestion]_controlador extends sistema_sistema_controlador {
    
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
    
    public function procesar() {
        // Determinar método a ejecutar
        $metodo = "accion_" . $this->formulario;
        
        if(method_exists(get_class($this), $metodo)) {
            if($this->controlPermiso($this->formulario)) {
                $this->respuesta = $this->$metodo();
            } else {
                $this->respuesta = '1002';
            }
        }
        
        // Finalizar transacción
        if($this->accion != "") {
            $this->objTransaccion->finalizarTransaccion(
                $this->codigoTransaccion, 
                $this->mensaje, 
                $this->respuesta
            );
        }
    }
    
    public function accion_[nombre]() {
        // Lógica de negocio
        $objModelo = new [modulo]_[modelo]_modelo();
        $objModelo->constructor($this->arrayDatos, $this->idUsuario);
        $this->respuesta = $objModelo->[metodo]();
        $this->renderFormularios();
    }
    
    protected function renderizar($archivo) {
        if($this->respuesta != "" && $this->accion != "") {
            $objSistema = new sistema_sistema_modelo();
            $xmlMensaje = $objSistema->alertasIdioma(
                $this->modulo, $this->gestion, $this->idioma, 
                $this->accion, $this->respuesta
            );
            $this->mensaje = "$xmlMensaje";
            $objAlerta = new alertas_modelo();
            $objAlerta->mostrar($xmlMensaje, $this->respuesta);
        }
        include("modulos/" . $this->modulo . "/PHP/vistas/" . $archivo . ".php");
    }
}
?>
```

---

### Estructura de Modelo

```php
<?php
require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

class [modulo]_[modelo]_modelo extends sistema_sistema_modelo {
    
    // Propiedades
    protected $idRegistro;
    protected $nombre;
    protected $descripcion;
    protected $idEstado;
    protected $motivo;
    
    /**
     * Constructor
     */
    public function constructor($datos, $idUsuario = null) {
        $this->idRegistro   = $this->validarEntrada($datos, 'idRegistro');
        $this->nombre       = $this->validarEntrada($datos, 'nombre');
        $this->descripcion  = $this->validarEntrada($datos, 'descripcion');
        $this->idEstado     = $this->validarEntrada($datos, 'idEstado');
        $this->motivo       = $this->validarEntrada($datos, 'motivo');
        $this->sisUsuarios  = $idUsuario;
        $this->modelo       = "[modulo]_[modelo]";
    }
    
    /**
     * Cargar registro por ID
     */
    public function cargar($idRegistro) {
        $sql = "SELECT [campo_id] AS idRegistro,
                       [campo_nombre] AS nombre,
                       [campo_descripcion] AS descripcion,
                       se_nombreEstado AS estado,
                       [campo_idEstado] AS idEstado
                FROM [nombre_tabla]
                INNER JOIN sistema_estados ON se_idEstado = [campo_idEstado]
                WHERE [campo_id] = :idRegistro";
        
        $arrayDatos = array('idRegistro' => $idRegistro);
        $listaPdo = $this->traerResultado($sql, $arrayDatos);
        $lista = $listaPdo['registros'];
        
        foreach($lista as $resultado) {
            $this->idRegistro   = $resultado['idRegistro'];
            $this->nombre       = $resultado['nombre'];
            $this->descripcion  = $resultado['descripcion'];
            $this->nombreEstado = $resultado['estado'];
            $this->idEstado     = $resultado['idEstado'];
        }
    }
    
    /**
     * Ingresar nuevo registro
     */
    public function ingresar() {
        $this->idEstado = 1;
        $this->idTipoEdicion = 1;
        
        $sql = "SELECT fun_[modulo]_[modelo]_ingresar(
                    :nombre, :descripcion, :idEstado, :idTipoEdicion, 
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'nombre'        => $this->nombre,
            'descripcion'   => $this->descripcion,
            'idEstado'      => $this->idEstado,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    /**
     * Guardar modificaciones
     */
    public function guardar() {
        $this->idTipoEdicion = 2;
        
        $sql = "SELECT fun_[modulo]_[modelo]_guardar(
                    :idRegistro, :nombre, :descripcion, :idTipoEdicion, 
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'idRegistro'    => $this->idRegistro,
            'nombre'        => $this->nombre,
            'descripcion'   => $this->descripcion,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    /**
     * Cambiar estado
     */
    public function cambioEstado($estado) {
        $this->idTipoEdicion = 3;
        
        $sql = "SELECT fun_[modulo]_[modelo]_cambioEstado(
                    :idRegistro, :idEstado, :idTipoEdicion, 
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'idRegistro'    => $this->idRegistro,
            'idEstado'      => $estado,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    /**
     * Listar registros
     */
    public function listar($filtros = array()) {
        $sql = "SELECT [campo_id] AS idRegistro,
                       [campo_nombre] AS nombre,
                       [campo_descripcion] AS descripcion,
                       se_nombreEstado AS estado,
                       [campo_idEstado] AS idEstado
                FROM [nombre_tabla]
                INNER JOIN sistema_estados ON se_idEstado = [campo_idEstado]
                WHERE 1=1";
        
        $arrayDatos = array();
        
        // Filtro por búsqueda
        if(isset($filtros['buscar']) && $filtros['buscar'] != "") {
            $sql .= " AND ([campo_nombre] LIKE ('%".$filtros['buscar']."%')
                      OR [campo_descripcion] LIKE ('%".$filtros['buscar']."%'))";
        }
        
        // Filtro por estado
        if(isset($filtros['estado']) && $filtros['estado'] != "") {
            $sql .= " AND [campo_idEstado] = :estado";
            $arrayDatos['estado'] = $filtros['estado'];
        }
        
        // Ordenamiento
        if(isset($filtros['order'])) {
            $sql .= " ORDER BY [campo_id]";
        }
        
        // Paginación
        if(isset($filtros['limite']) && $filtros['limite'] > 0) {
            $pagina = 0;
            if(isset($filtros['pagina']) && $filtros['pagina'] > 0) {
                $pagina = ($filtros['pagina'] - 1) * $filtros['limite'];
            }
            $sql .= " LIMIT ".$pagina.",".$filtros['limite'];
        }
        
        $lista = $this->traerResultado($sql, $arrayDatos);
        return $lista;
    }
    
    /**
     * Obtener nombre
     */
    public function obtenerNombre() {
        return $this->nombre;
    }
}
?>
```

---

### Parámetros de Enrutamiento

| Parámetro | Método HTTP | Propósito | Ejemplo |
|-----------|-------------|-----------|---------|
| `modulo` | REQUEST | Módulo del sistema | `sistema`, `perfil`, `productos` |
| `gestion` | REQUEST | Gestión dentro del módulo | `usuarios`, `modulos`, `productos` |
| `accion` | POST | Acción a ejecutar | `usuarioIngresar`, `productoModificar` |
| `formulario` | POST | Formulario a mostrar | `usuarioFicha`, `productosListar` |
| `idFicha` | POST | ID del registro a editar | `5`, `0` (nuevo) |
| `idRegistro` | POST | ID del registro | `5` |
| `txtNombre` | POST | Campo de texto nombre | `Juan` |
| `txtMail` | POST | Campo de texto email | `juan@ejemplo.com` |
| `passClave` | POST | Campo de contraseña | `clave123` |
| `selIdUsuario` | POST | Select de usuario | `5` |
| `rbutonAvatar` | POST | Radio button de avatar | `avatar1` |

---

### Códigos de Respuesta

| Código | Nombre | Tipo | Descripción |
|--------|--------|------|-------------|
| 1000 | Transaccion Exitosa | positivo | Operación realizada con éxito |
| 1001 | Transaccion Fallida | negativo | Error en la transacción |
| 1002 | Falta Permiso | negativo | Usuario sin permisos |
| 1003 | Registro Duplicado | negativo | El registro ya existe |
| 1004 | Clave Incorrecta | negativo | Contraseña errónea |
| 1005 | Foto subida correctamente | positivo | Upload exitoso |
| 1006 | No hay foto | negativo | Sin imagen |
| 1007 | Error en subir la foto | negativo | Error en upload |
| 1008 | Error Clave | negativo | Validación de clave fallida |
| 1009 | Error en la transacción | negativo | Código transaccional duplicado |
| 3001 | Duplicado en contacto | negativo | Contacto duplicado |

---

### Estados del Sistema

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

### Tipos de Edición

| ID | Nombre | Descripción |
|----|--------|-------------|
| 1 | Alta | Ingreso de un registro |
| 2 | Actualizacion de Datos | Modificación de datos |
| 3 | Cambio Estado | Cambio de estado |
| 4 | Cambio Clave | Cambio de contraseña (perfil) |
| 5 | Automatica | Proceso automatizado |
| 6 | Reseteo Clave | Asignación de clave por administrador |

---

## 🔗 Enlaces Útiles

### Documentación Oficial

| Recurso | Enlace |
|---------|--------|
| **Gentelella Documentation** | [colorlibhq.github.io/gentelella](https://colorlibhq.github.io/gentelella/) |
| **Bootstrap 4 Documentation** | [getbootstrap.com/docs/4.0](https://getbootstrap.com/docs/4.0/) |
| **Composer Documentation** | [getcomposer.org/doc](https://getcomposer.org/doc/) |
| **PHP Documentation** | [php.net/manual/es](https://www.php.net/manual/es/) |
| **MySQL Documentation** | [dev.mysql.com/doc](https://dev.mysql.com/doc/) |
| **PDO Documentation** | [php.net/manual/es/book.pdo.php](https://www.php.net/manual/es/book.pdo.php) |

### Librerías JavaScript Incluidas

| Librería | Enlace |
|----------|--------|
| **jQuery** | [jquery.com](https://jquery.com/) |
| **Font Awesome** | [fontawesome.com](https://fontawesome.com/) |
| **DataTables** | [datatables.net](https://datatables.net/) |
| **Chart.js** | [chartjs.org](https://www.chartjs.org/) |
| **FullCalendar** | [fullcalendar.io](https://fullcalendar.io/) |
| **Select2** | [select2.org](https://select2.org/) |
| **Parsley.js** | [parsleyjs.org](https://parsleyjs.org/) |
| **PNotify** | [sciactive.com/pnotify](https://sciactive.com/pnotify/) |
| **Tinymce** | [tinymce.com](https://www.tinymce.com/) |
| **Dropzone** | [dropzonejs.com](https://www.dropzonejs.com/) |

### Seguridad y Buenas Prácticas

| Recurso | Enlace |
|---------|--------|
| **OWASP Top 10** | [owasp.org/www-project-top-ten](https://owasp.org/www-project-top-ten/) |
| **PHP The Right Way** | [phptherightway.com](https://phptherightway.com/) |
| **PHP Security Manual** | [phptherightway.com/pages/Security.html](https://phptherightway.com/pages/Security.html) |
| **Password Hashing** | [php.net/manual/es/function.password-hash.php](https://www.php.net/manual/es/function.password-hash.php) |

---

## 📊 Historial de Versiones

### Alpha 1.0.1 (Actual)

**Fecha:** 25 de marzo de 2026

**Estado:** Estable (mantenimiento)

**Características:**
- ✅ Arquitectura MVC personalizada
- ✅ Sistema de módulos independiente
- ✅ Integración con Gentella Admin Template
- ✅ Sistema de usuarios y permisos
- ✅ Encriptación de contraseñas (MD5 + base64)
- ✅ ORM personalizado con PDO
- ✅ CLI `mulita` para instalación y servidor dev
- ✅ Transacciones y auditoría
- ✅ Web Services básicos

**Conocido como:** Versión piloto del framework

---

### Versiones Futuras (Roadmap)

#### Alpha 1.1.0 (Planificada)

**Mejoras de seguridad:**
- 🔐 Migrar a password_hash()
- 🛡️ Agregar htmlspecialchars() en output
- 🔒 Regeneración de ID de sesión

**Mejoras de CLI:**
- 🛠️ Comando `make:modulo`
- 🛠️ Comando `make:modelo`
- 🛠️ Comando `make:controlador`

---

#### Alpha 1.2.0 (Planificada)

**Mejoras de ORM:**
- 🗄️ Relaciones entre modelos
- 🗄️ Query builder avanzado
- 🗄️ Eager loading

**Mejoras de tests:**
- 🧪 Integrar PHPUnit
- 🧪 Tests de integración

---

#### Alpha 2.0.0 (Futuro)

**Mejoras mayores:**
- 📦 Migrar a npm/yarn para vendors JS
- 📊 Sistema de migraciones de BD
- 📝 Generador de código
- 🔄 CI/CD pipeline

---

## 📝 Checklist de Desarrollo

### Antes de Crear un Módulo

- [ ] Definir nombre del módulo
- [ ] Identificar gestiones necesarias
- [ ] Listar acciones requeridas
- [ ] Diseñar estructura de tablas
- [ ] Planificar permisos

### Durante el Desarrollo

- [ ] Crear estructura de directorios
- [ ] Crear tablas en BD
- [ ] Crear funciones almacenadas
- [ ] Crear modelo (CRUD)
- [ ] Crear controlador (acciones)
- [ ] Crear vistas
- [ ] Registrar en menú
- [ ] Asignar permisos en BD

### Antes de Desplegar

- [ ] Probar todas las acciones
- [ ] Verificar permisos
- [ ] Validar formularios
- [ ] Probar en diferentes navegadores
- [ ] Revisar logs de errores
- [ ] Backup de base de datos
- [ ] Documentar cambios

---

## 📞 Contacto y Soporte

| Propósito | Email |
|-----------|-------|
| 🟢 Proyectos Open Source | `proyectos@openmulita.com` |
| 🔵 Consultas Generales | `info@openmulita.com` |
| 🟠 Proyectos Comerciales | `algo@openmulita.com` |
| 🌐 Web | `openmulita.com` |

---

## 🎯 Índice Completo de la Documentación

| # | Sección | Archivo | Descripción |
|---|---------|---------|-------------|
| 0 | Índice | [README.md](README.md) | Índice de documentación |
| 1 | Introducción | [01-introduccion.md](01-introduccion.md) | ¿Qué es openMulita? |
| 2 | Licencias | [02-licencias.md](02-licencias.md) | Licencias y créditos |
| 3 | Instalación | [03-instalacion.md](03-instalacion.md) | Guía de instalación |
| 4 | Arquitectura | [04-arquitectura.md](04-arquitectura.md) | Patrón MVC y flujo |
| 5 | Estructura | [05-estructura.md](05-estructura.md) | Directorios del proyecto |
| 6 | Gentella | [06-gentella.md](06-gentella.md) | Template UI |
| 7 | Módulos | [07-modulos.md](07-modulos.md) | Sistema de módulos |
| 8 | API | [08-api.md](08-api.md) | AJAX y Web Services |
| 9 | Usuarios | [09-usuarios.md](09-usuarios.md) | Gestión de usuarios |
| 10 | CLI | [10-cli.md](10-cli.md) | Comandos mulita |
| 11 | Base de Datos | [11-base-datos.md](11-base-datos.md) | Esquema y ORM |
| 12 | Seguridad | [12-seguridad.md](12-seguridad.md) | Prácticas de seguridad |
| 13 | Desarrollo | [13-desarrollo.md](13-desarrollo.md) | Extender el sistema |
| 14 | Anexos | [14-anexos.md](14-anexos.md) | Glosario y referencias |

---

## ✅ Estado de la Documentación

```
Progreso: 14/14 secciones completadas

[████████████████████████████████████████████████] 100%

✅ Completado: 14
⬜ Pendiente: 0
```

---

**¡Documentación básica completada!** 🎉

---

**Última actualización:** 25 de marzo de 2026  
**Versión del documento:** 1.0

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
