# 13 - Desarrollo y Extensión

> Aprendé a añadir nuevas funcionalidades, módulos y librerías a openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

Esta sección cubre cómo extender y personalizar openMulita Piloto:

- ✅ **Crear nuevos módulos** - Estructura y convenciones
- ✅ **Añadir funcionalidades** - Controladores, modelos, vistas
- ✅ **Integrar librerías** - PHP (Composer) y JavaScript (manual)
- ✅ **Buenas prácticas** - Convenciones y estándares
- ✅ **Limitaciones conocidas** - Áreas de mejora

---

## 🛠️ Añadir Nuevas Funcionalidades

### Flujo de Desarrollo Típico

```
1. Planificar nueva funcionalidad
   ↓
2. Crear estructura de módulo (si corresponde)
   ↓
3. Crear modelo (acceso a datos)
   ↓
4. Crear controlador (lógica de negocio)
   ↓
5. Crear vistas (presentación)
   ↓
6. Registrar en menú
   ↓
7. Asignar permisos
   ↓
8. Probar funcionalidad
```

---

### Ejemplo: Módulo de Productos

#### Paso 1: Crear Estructura de Directorios

```bash
cd modulos/
mkdir -p productos/PHP/controladores
mkdir -p productos/PHP/modelos
mkdir -p productos/PHP/vistas
mkdir -p productos/PHP/entradas
mkdir -p productos/PHP/ajax
mkdir -p productos/PHP/log
mkdir -p productos/JS
mkdir -p productos/imagenes
mkdir -p productos/XML
mkdir -p productos/log
```

**Estructura resultante:**
```
modulos/productos/
├── 📁 PHP/
│   ├── 📁 controladores/
│   ├── 📁 modelos/
│   ├── 📁 vistas/
│   ├── 📁 entradas/
│   ├── 📁 ajax/
│   └── 📁 log/
├── 📁 JS/
├── 📁 imagenes/
├── 📁 XML/
└── 📁 log/
```

---

#### Paso 2: Crear Tabla en Base de Datos

**Archivo:** `productos_tabla.sql`

```sql
CREATE TABLE `productos` (
  `pp_idProducto` int(10) NOT NULL AUTO_INCREMENT,
  `pp_nombreProducto` varchar(100) NOT NULL,
  `pp_descripcionProducto` text,
  `pp_precioProducto` decimal(10,2) NOT NULL,
  `pp_stockProducto` int(10) DEFAULT 0,
  `pp_idCategoria` int(3) DEFAULT NULL,
  `pp_imagenProducto` varchar(50) DEFAULT NULL,
  `pp_idEstado` int(3) NOT NULL DEFAULT 1,
  `pp_fechaIngreso` datetime NOT NULL,
  `pp_idUsuarioIngreso` int(10) NOT NULL,
  `pp_idTipoEdicion` int(3) NOT NULL,
  `pp_fechaEdicion` datetime NOT NULL,
  `pp_idUsuarioEdito` int(10) NOT NULL,
  `pp_motivoProducto` text,
  PRIMARY KEY (`pp_idProducto`),
  KEY `pp_idEstado` (`pp_idEstado`),
  KEY `pp_idTipoEdicion` (`pp_idTipoEdicion`),
  KEY `pp_idUsuarioIngreso` (`pp_idUsuarioIngreso`),
  KEY `pp_idUsuarioEdito` (`pp_idUsuarioEdito`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`pp_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`),
  CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`pp_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`),
  CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`pp_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`),
  CONSTRAINT `productos_ibfk_4` FOREIGN KEY (`pp_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Tabla de productos del sistema';
```

**Función almacenada para ingresar:**
```sql
DELIMITER $$
CREATE FUNCTION fun_productos_productos_ingresar(
    par_nombre VARCHAR(100),
    par_descripcion TEXT,
    par_precio DECIMAL(10,2),
    par_stock INT(10),
    par_idCategoria INT(3),
    par_idEstado INT(3),
    par_idTipoEdicion INT(3),
    par_motivo TEXT,
    par_sisUsuarios INT(10)
) RETURNS INT
BEGIN
    DECLARE nuevo_id INT;
    
    INSERT INTO productos (
        pp_nombreProducto,
        pp_descripcionProducto,
        pp_precioProducto,
        pp_stockProducto,
        pp_idCategoria,
        pp_idEstado,
        pp_fechaIngreso,
        pp_idUsuarioIngreso,
        pp_idTipoEdicion,
        pp_fechaEdicion,
        pp_idUsuarioEdito,
        pp_motivoProducto
    ) VALUES (
        par_nombre,
        par_descripcion,
        par_precio,
        par_stock,
        par_idCategoria,
        par_idEstado,
        NOW(),
        par_sisUsuarios,
        par_idTipoEdicion,
        NOW(),
        par_sisUsuarios,
        par_motivo
    );
    
    SET nuevo_id = LAST_INSERT_ID();
    RETURN nuevo_id;
END$$
DELIMITER ;
```

---

#### Paso 3: Crear Modelo

**Archivo:** `modulos/productos/PHP/modelos/productos_productos_modelo.php`

```php
<?php
/**
 * Modelo de Productos
 * Gestiona el acceso a datos de la tabla 'productos'
 */

require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

class productos_productos_modelo extends sistema_sistema_modelo {
    
    // Propiedades (mapeo de tabla)
    protected $idProducto;
    protected $nombre;
    protected $descripcion;
    protected $precio;
    protected $stock;
    protected $idCategoria;
    protected $imagen;
    protected $idEstado;
    protected $motivo;
    
    /**
     * Constructor
     */
    public function constructor($producto, $idUsuario = null) {
        $this->idProducto   = $this->validarEntrada($producto, 'idRegistro');
        $this->nombre       = $this->validarEntrada($producto, 'nombre');
        $this->descripcion  = $this->validarEntrada($producto, 'descripcion');
        $this->precio       = $this->validarEntrada($producto, 'precio');
        $this->stock        = $this->validarEntrada($producto, 'stock');
        $this->idCategoria  = $this->validarEntrada($producto, 'idCategoria');
        $this->imagen       = $this->validarEntrada($producto, 'imagen');
        $this->idEstado     = $this->validarEntrada($producto, 'idEstado');
        $this->motivo       = $this->validarEntrada($producto, 'motivo');
        $this->sisUsuarios  = $idUsuario;
        $this->modelo       = "productos_productos";
    }
    
    /**
     * Cargar producto por ID
     */
    public function cargar($idProducto) {
        $sql = "SELECT pp_idProducto,
                       pp_nombreProducto,
                       pp_descripcionProducto,
                       pp_precioProducto,
                       pp_stockProducto,
                       pp_idCategoria,
                       pp_imagenProducto,
                       se_nombreEstado,
                       pp_idEstado
                FROM productos
                INNER JOIN sistema_estados ON se_idEstado = pp_idEstado
                WHERE pp_idProducto = :idProducto";
        
        $arrayDatos = array('idProducto' => $idProducto);
        $listaPdo = $this->traerResultado($sql, $arrayDatos);
        $lista = $listaPdo['registros'];
        
        foreach($lista as $resultado) {
            $this->idProducto   = $resultado['pp_idProducto'];
            $this->nombre       = $resultado['pp_nombreProducto'];
            $this->descripcion  = $resultado['pp_descripcionProducto'];
            $this->precio       = $resultado['pp_precioProducto'];
            $this->stock        = $resultado['pp_stockProducto'];
            $this->idCategoria  = $resultado['pp_idCategoria'];
            $this->imagen       = $resultado['pp_imagenProducto'];
            $this->nombreEstado = $resultado['se_nombreEstado'];
            $this->idEstado     = $resultado['pp_idEstado'];
        }
    }
    
    /**
     * Ingresar nuevo producto
     */
    public function ingresar() {
        $this->idEstado = 1;
        $this->idTipoEdicion = 1;
        
        $sql = "SELECT fun_productos_productos_ingresar(
                    :nombre, :descripcion, :precio, :stock,
                    :idCategoria, :idEstado, :idTipoEdicion,
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'nombre'        => $this->nombre,
            'descripcion'   => $this->descripcion,
            'precio'        => $this->precio,
            'stock'         => $this->stock,
            'idCategoria'   => $this->idCategoria,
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
        
        $sql = "SELECT fun_productos_productos_guardar(
                    :idProducto, :nombre, :descripcion, :precio,
                    :stock, :idCategoria, :idTipoEdicion,
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'idProducto'    => $this->idProducto,
            'nombre'        => $this->nombre,
            'descripcion'   => $this->descripcion,
            'precio'        => $this->precio,
            'stock'         => $this->stock,
            'idCategoria'   => $this->idCategoria,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    /**
     * Cambiar estado del producto
     */
    public function cambioEstado($estado) {
        $this->idTipoEdicion = 3;
        
        $sql = "SELECT fun_productos_productos_cambioEstado(
                    :idProducto, :idEstado, :idTipoEdicion,
                    :motivo, :sisUsuarios
                ) AS funcion_retorno";
        
        $arrayDatos = array(
            'idProducto'    => $this->idProducto,
            'idEstado'      => $estado,
            'idTipoEdicion' => $this->idTipoEdicion,
            'motivo'        => $this->motivo,
            'sisUsuarios'   => $this->sisUsuarios
        );
        
        $retorno = $this->ejecutarFuncion($sql, $arrayDatos);
        return $retorno;
    }
    
    /**
     * Listar productos
     */
    public function listar($filtros = array()) {
        $sql = "SELECT pp_idProducto AS idRegistro,
                       pp_nombreProducto AS nombre,
                       pp_descripcionProducto AS descripcion,
                       pp_precioProducto AS precio,
                       pp_stockProducto AS stock,
                       se_nombreEstado AS estado,
                       pp_idEstado AS idEstado
                FROM productos
                INNER JOIN sistema_estados ON se_idEstado = pp_idEstado
                WHERE 1=1";
        
        $arrayDatos = array();
        
        // Filtro por búsqueda
        if(isset($filtros['buscar']) && $filtros['buscar'] != "") {
            $sql .= " AND (pp_nombreProducto LIKE ('%".$filtros['buscar']."%')
                      OR pp_descripcionProducto LIKE ('%".$filtros['buscar']."%'))";
        }
        
        // Filtro por estado
        if(isset($filtros['estado']) && $filtros['estado'] != "") {
            $sql .= " AND pp_idEstado = :estado";
            $arrayDatos['estado'] = $filtros['estado'];
        }
        
        // Ordenamiento
        if(isset($filtros['order'])) {
            $sql .= " ORDER BY pp_idProducto";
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
     * Obtener nombre del producto
     */
    public function obtenerNombre() {
        return $this->nombre;
    }
    
    /**
     * Obtener precio
     */
    public function obtenerPrecio() {
        return $this->precio;
    }
}
?>
```

---

#### Paso 4: Crear Controlador

**Archivo:** `modulos/productos/PHP/controladores/productos_productos_controlador.php`

```php
<?php
/**
 * Controlador de Productos
 * Gestiona todas las operaciones relacionadas con productos
 */

require_once("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
require_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

class productos_productos_controlador extends sistema_sistema_controlador {
    
    /**
     * Acción: Mostrar dashboard de productos
     */
    public function accion_dashboardGeneral() {
        $this->renderizar('productos_dashboard');
    }
    
    /**
     * Acción: Listar productos
     */
    public function accion_productosListar() {
        $this->renderizar('productos_productos_tabla');
    }
    
    /**
     * Acción: Mostrar ficha de producto
     */
    public function accion_productoFicha() {
        $this->renderizar('productos_producto_ficha');
    }
    
    /**
     * Acción: Ingresar nuevo producto
     */
    public function accion_productoIngresar() {
        if(isset($this->arrayDatos['nombre']) && $this->arrayDatos['nombre'] != "") {
            $objProducto = new productos_productos_modelo();
            $objProducto->constructor($this->arrayDatos, $this->idUsuario);
            $this->respuesta = $objProducto->ingresar();
        }
        $this->renderFormularios();
    }
    
    /**
     * Acción: Modificar producto
     */
    public function accion_productoModificar() {
        $objProducto = new productos_productos_modelo();
        $objProducto->constructor($this->arrayDatos, $this->idUsuario);
        $this->respuesta = $objProducto->guardar();
        $this->renderFormularios();
    }
    
    /**
     * Acción: Activar producto
     */
    public function accion_productoActivar() {
        $objProducto = new productos_productos_modelo();
        $objProducto->constructor($this->arrayDatos, $this->idUsuario);
        if($this->validadorClave($this->clave)) {
            $this->respuesta = $objProducto->cambioEstado(2);
        } else {
            $this->respuesta = '1004';
        }
        $this->renderFormularios();
    }
    
    /**
     * Acción: Desactivar producto
     */
    public function accion_productoDesactivar() {
        $objProducto = new productos_productos_modelo();
        $objProducto->constructor($this->arrayDatos, $this->idUsuario);
        if($this->validadorClave($this->clave)) {
            $this->respuesta = $objProducto->cambioEstado(3);
        } else {
            $this->respuesta = '1004';
        }
        $this->renderFormularios();
    }
    
    /**
     * Acción: Eliminar producto
     */
    public function accion_productoBorrar() {
        $objProducto = new productos_productos_modelo();
        $objProducto->constructor($this->arrayDatos, $this->idUsuario);
        if($this->validadorClave($this->clave)) {
            $this->respuesta = $objProducto->cambioEstado(4);
        } else {
            $this->respuesta = '1004';
        }
        $this->renderFormularios();
    }
}
?>
```

---

#### Paso 5: Crear Vistas

##### Dashboard (`modulos/productos/PHP/vistas/productos_dashboard.php`)

```php
<?php
include("configuracion/globales.php");
include_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

$objProducto = new productos_productos_modelo();
$total = $objProducto->totalProductos();
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Dashboard de Productos</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                <div class="row top_tiles">
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Total Productos</span>
                        <span class="tile_count_number"><?php echo $total; ?></span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Productos Activos</span>
                        <span class="tile_count_number"><?php echo $activos; ?></span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Valor en Stock</span>
                        <span class="tile_count_number">$<?php echo number_format($valorStock, 2); ?></span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Categorías</span>
                        <span class="tile_count_number"><?php echo $totalCategorias; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
?>
```

---

##### Tabla (`modulos/productos/PHP/vistas/productos_productos_tabla.php`)

```php
<?php
include("configuracion/globales.php");
include_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

$objProducto = new productos_productos_modelo();
$lista = $objProducto->listar();
?>

<div class="x_panel">
    <div class="x_title">
        <h2>Listado de Productos</h2>
        <ul class="nav navbar-right panel_toolbox">
            <li>
                <form method="POST" action="sistema.php">
                    <input type="hidden" name="modulo" value="productos">
                    <input type="hidden" name="gestion" value="productos">
                    <input type="hidden" name="formulario" value="productoFicha">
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
        <table class="table table-striped table-bordered" id="datatable-productos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($lista['registros'] as $producto): ?>
                <tr>
                    <td><?=$producto['idRegistro']?></td>
                    <td><?=$producto['nombre']?></td>
                    <td><?=$producto['descripcion']?></td>
                    <td>$<?=number_format($producto['precio'], 2)?></td>
                    <td><?=$producto['stock']?></td>
                    <td>
                        <span class="badge badge-<?=($producto['idEstado']==2)?'success':'secondary'?>">
                            <?=$producto['estado']?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="sistema.php" style="display:inline;">
                            <input type="hidden" name="modulo" value="productos">
                            <input type="hidden" name="gestion" value="productos">
                            <input type="hidden" name="formulario" value="productoFicha">
                            <input type="hidden" name="idFicha" value="<?=$producto['idRegistro']?>">
                            <button class="btn btn-primary btn-sm">
                                <i class="fa fa-edit"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#datatable-productos').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json"
        }
    });
});
</script>
?>
```

---

#### Paso 6: Registrar en el Menú

**Archivo:** `web/templatePHP/sistema/menu_izquierda.php`

```html
<!-- Módulo Productos -->
<li>
    <form action="sistema.php" method="POST">
        <input type='hidden' name='modulo' value='productos'>
        <input type='hidden' name='gestion' value='productos'>
        <input type='hidden' name='formulario' value='dashboardGeneral'>
        <input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
        <button class='btn btn-link'>
            <i class='fa fa-box'></i> Productos
        </button>
    </form>
</li>

<li>
    <ul class="nav child_menu">
        <li>
            <form action="sistema.php" method="POST">
                <input type='hidden' name='modulo' value='productos'>
                <input type='hidden' name='gestion' value='productos'>
                <input type='hidden' name='formulario' value='productosListar'>
                <button type="button">Listado</button>
            </form>
        </li>
        <li>
            <form action="sistema.php" method="POST">
                <input type='hidden' name='modulo' value='productos'>
                <input type='hidden' name='gestion' value='productos'>
                <input type='hidden' name='formulario' value='productoFicha'>
                <input type='hidden' name='idFicha' value='0'>
                <button type="button">Nuevo Producto</button>
            </form>
        </li>
    </ul>
</li>
```

---

#### Paso 7: Registrar Permisos en BD

**SQL para registrar módulo, gestiones y acciones:**

```sql
-- Registrar módulo
INSERT INTO sistema_modulos (
    sm_nombreModulo, sm_parametroModulo, sm_descripcionModulo,
    sm_idEstado, sm_fechaIngreso, sm_idUsuarioIngreso,
    sm_idTipoEdicion, sm_fechaEdicion, sm_idUsuarioEdito, sm_motivoModulo
) VALUES (
    'Productos', 'productos', 'Módulo de gestión de productos',
    2, NOW(), 1, 1, NOW(), 1, 'Nuevo módulo'
);

SET @idModulo = (SELECT sm_idModulo FROM sistema_modulos WHERE sm_parametroModulo = 'productos');

-- Registrar gestión
INSERT INTO sistema_gestiones (
    sg_nombreGestion, sg_idModulo, sg_parametroGestion, sg_descripcionGestion,
    sg_idEstado, sg_fechaIngreso, sg_idUsuarioIngreso,
    sg_idTipoEdicion, sg_fechaEdicion, sg_idUsuarioEdito, sg_motivoGestion
) VALUES (
    'Productos', @idModulo, 'productos', 'Gestión de productos del sistema',
    2, NOW(), 1, 1, NOW(), 1, ''
);

SET @idGestion = (SELECT sg_idGestion FROM sistema_gestiones WHERE sg_parametroGestion = 'productos');

-- Registrar acciones
INSERT INTO sistema_acciones (
    sa_nombreAccion, sa_idModulo, sa_idGestion, sa_parametroAccion, sa_descripcionAccion,
    sa_idEstado, sa_fechaIngreso, sa_idUsuarioIngreso,
    sa_idTipoEdicion, sa_fechaEdicion, sa_idUsuarioEdito, sa_motivoAccion
) VALUES
('Listar Productos', @idModulo, @idGestion, 'productosListar', 'Lista productos del sistema',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Ficha Producto', @idModulo, @idGestion, 'productoFicha', 'Accede a ficha de producto',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Ingresar Producto', @idModulo, @idGestion, 'productoIngresar', 'Ingresa nuevo producto',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Modificar Producto', @idModulo, @idGestion, 'productoModificar', 'Modifica producto',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Activar Producto', @idModulo, @idGestion, 'productoActivar', 'Activa producto',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Desactivar Producto', @idModulo, @idGestion, 'productoDesactivar', 'Desactiva producto',
 2, NOW(), 1, 1, NOW(), 1, ''),
('Borrar Producto', @idModulo, @idGestion, 'productoBorrar', 'Elimina producto',
 2, NOW(), 1, 1, NOW(), 1, '');
```

---

## 📦 Integración de Nuevas Librerías

### PHP vía Composer

**Directorio:** `/librerias/`

#### Paso 1: Agregar Dependencia

```bash
cd librerias/

# Agregar librería (ejemplo: Monolog para logs)
composer require monolog/monolog
```

#### Paso 2: Configurar Autoload

**Archivo:** `librerias/composer.json`

```json
{
    "name": "damdelgado109/librerias",
    "authors": [
        {
            "name": "Damian Delgado",
            "email": "dam.delgado.109@gmail.com"
        }
    ],
    "require": {
        "monolog/monolog": "^2.0"
    },
    "autoload": {
        "psr-4": {
            "OpenMulita\\": "src/"
        }
    }
}
```

#### Paso 3: Instalar

```bash
composer install
```

#### Paso 4: Usar en Código

```php
<?php
require_once("librerias/vendor/autoload.php");

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$log = new Logger('openmulita');
$log->pushHandler(new StreamHandler('modulos/sistema/PHP/log/sistema.log', Logger::WARNING));

$log->warning('Mensaje de prueba', ['usuario' => $SISUSER]);
?>
```

---

### JavaScript Manual (vendors)

**Directorio:** `/web/vendors/`

> ⚠️ **Nota:** El sistema usa instalación manual de librerías JavaScript (sin npm/yarn).

#### Paso 1: Descargar Librería

```bash
# Ejemplo: Descargar SweetAlert2
cd web/vendors/
wget https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js
```

#### Paso 2: Incluir en Interface

**Archivo:** `web/interface.php`

```html
<head>
    <!-- Otros scripts -->
    
    <!-- SweetAlert2 -->
    <script src="web/vendors/sweetalert2.all.min.js"></script>
</head>
```

#### Paso 3: Usar en Código

```javascript
// En lugar de alert() nativo
Swal.fire({
    title: '¿Estás seguro?',
    text: "No podrás revertir esto",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#19a1b7',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
}).then((result) => {
    if (result.isConfirmed) {
        // Ejecutar acción
        Swal.fire(
            'Eliminado',
            'El registro fue eliminado',
            'success'
        )
    }
})
```

---

### Consideración Futura: Migrar a npm/yarn

**Recomendación:** Para proyectos nuevos, considerar migrar a npm o yarn.

**Ventajas:**
- ✅ Gestión automática de dependencias
- ✅ Actualizaciones simplificadas
- ✅ Tree-shaking (reducir tamaño)
- ✅ Ecosistema más amplio

**Ejemplo package.json:**
```json
{
  "name": "openmulita-piloto",
  "version": "1.0.0",
  "description": "Framework PHP openMulita Piloto",
  "scripts": {
    "build": "webpack --mode production",
    "dev": "webpack --mode development"
  },
  "dependencies": {
    "bootstrap": "^4.6.0",
    "jquery": "^3.6.0",
    "datatables.net": "^1.11.0"
  },
  "devDependencies": {
    "webpack": "^5.0.0",
    "webpack-cli": "^4.0.0"
  }
}
```

---

## 📏 Buenas Prácticas del Sistema

### Convenciones de Nombres

| Elemento | Convención | Ejemplo |
|----------|------------|---------|
| **Módulo** | minúsculas | `productos` |
| **Gestión** | minúsculas | `usuarios` |
| **Acción** | camelCase | `usuarioIngresar` |
| **Controlador** | `[modulo]_[gestion]_controlador` | `productos_productos_controlador` |
| **Modelo** | `[modulo]_[modelo]_modelo` | `productos_productos_modelo` |
| **Vista** | `[modulo]_[vista].php` | `productos_producto_ficha.php` |
| **Método acción** | `accion_[nombre]()` | `accion_productoIngresar()` |
| **Variable POST** | `txt[Nombre]`, `sel[Id]`, `pass[Clave]` | `txtNombre`, `selIdUsuario` |

---

### Estructura de Código

#### Controladores

```php
<?php
/**
 * [Descripción del controlador]
 * 
 * PHP version 7.4
 * 
 * @category Categoria
 * @package  Paquete
 * @author   Autor <email@example.com>
 * @license  MIT License
 * @link     Enlace
 */

require_once("ruta/al/modelo");

class [modulo]_[gestion]_controlador extends sistema_sistema_controlador {
    
    /**
     * [Descripción del método]
     * 
     * @return void
     */
    public function accion_[nombre]() {
        // Lógica de negocio
    }
}
?>
```

#### Modelos

```php
<?php
/**
 * [Descripción del modelo]
 * 
 * PHP version 7.4
 * 
 * @category Categoria
 * @package  Paquete
 * @author   Autor <email@example.com>
 * @license  MIT License
 * @link     Enlace
 */

require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

class [modulo]_[modelo]_modelo extends sistema_sistema_modelo {
    
    // Propiedades
    protected $propiedad;
    
    /**
     * Constructor
     * 
     * @param array $datos     Datos del registro
     * @param int   $idUsuario ID del usuario
     * 
     * @return void
     */
    public function constructor($datos, $idUsuario = null) {
        // Inicializar propiedades
    }
}
?>
```

---

### Comentarios y Documentación

**Recomendado:**
```php
<?php
/**
 * Esta función se encarga de ingresar un nuevo producto
 * 
 * @return int ID del producto ingresado
 */
public function ingresar() {
    // Validar datos
    if($this->nombre == "") {
        return 0;
    }
    
    // Ejecutar inserción
    $sql = "SELECT fun_productos_ingresar(...)";
    return $this->ejecutarFuncion($sql, $arrayDatos);
}
?>
```

**Evitar:**
```php
<?php
// Esta es la funcion que ingresa productos
// Autor: Juan
// Fecha: 2026-03-25
// Esta funcion es muy importante
// No borrar este comentario
public function ingresar() {
    // ...
}
?>
```

---

## ⚠️ Limitaciones Conocidas

### 1. Vendors JavaScript Manuales

**Problema:**
- ❌ Sin gestor de paquetes (npm/yarn)
- ❌ Actualizaciones manuales
- ❌ Sin tree-shaking
- ❌ Dependencias no trackeadas

**Solución temporal:**
- Mantener lista de vendors en documentación
- Verificar versiones periódicamente

**Solución futura:**
- Migrar a npm o yarn
- Usar webpack o Vite para bundling

---

### 2. CLI Precario

**Problema:**
- ❌ Solo 2 comandos (instalar, servidor)
- ❌ Sin generación de código
- ❌ Sin migraciones
- ❌ Sin comandos custom

**Comparación:**
| Funcionalidad | mulita | Laravel Artisan |
|---------------|--------|-----------------|
| Servidor dev | ✅ | ✅ |
| Instalación | ✅ | ✅ |
| make:controller | ❌ | ✅ |
| make:model | ❌ | ✅ |
| migrate | ❌ | ✅ |
| test | ❌ | ✅ |

**Solución futura:**
- Agregar comandos `make:`
- Implementar migraciones
- Agregar tests CLI

---

### 3. ORM Básico

**Problema:**
- ❌ Sin relaciones automáticas
- ❌ Sin eager loading
- ❌ Sin query builder avanzado
- ❌ Funciones almacenadas requeridas

**Comparación:**
| Funcionalidad | openMulita ORM | Eloquent |
|---------------|----------------|----------|
| CRUD básico | ✅ | ✅ |
| Relaciones | ❌ | ✅ |
| Eager loading | ❌ | ✅ |
| Query builder | Básico | Avanzado |
| Migrations | ❌ | ✅ |

**Solución futura:**
- Implementar relaciones
- Agregar query builder
- Crear sistema de migraciones

---

### 4. Encriptación Obsoleta

**Problema:**
- ❌ MD5 + base64 (no seguro)
- ❌ Sin salt único por contraseña
- ❌ Vulnerable a fuerza bruta

**Solución:**
```php
// Migrar a password_hash()
protected function encriptarClave($clave) {
    return password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
}

protected function validarClave($clave) {
    return password_verify($clave, $this->clave);
}
```

---

### 5. Sin Tests Automatizados

**Problema:**
- ❌ Sin PHPUnit
- ❌ Sin tests de integración
- ❌ Sin CI/CD

**Solución futura:**
```bash
# Agregar PHPUnit
composer require --dev phpunit/phpunit

# Crear tests/
mkdir tests
cd tests

# Ejemplo: tests/UsuarioTest.php
<?php
use PHPUnit\Framework\TestCase;

class UsuarioTest extends TestCase {
    public function testLoginExitoso() {
        $objUsuario = new sistema_usuarios_modelo();
        $objUsuario->constructor(['nombre' => 'admin', 'clave' => 'admin']);
        $this->assertTrue($objUsuario->loginUsuario());
    }
}
?>
```

---

## 🎯 Áreas de Mejora

### Prioridad Alta

| Mejora | Descripción | Impacto |
|--------|-------------|---------|
| **password_hash()** | Migrar encriptación de contraseñas | 🔴 Crítico |
| **htmlspecialchars()** | Sanitizar output para prevenir XSS | 🔴 Crítico |
| **PHPUnit** | Agregar tests automatizados | 🟡 Alto |
| **Comandos CLI** | Agregar make:controller, make:modelo | 🟡 Alto |

### Prioridad Media

| Mejora | Descripción | Impacto |
|--------|-------------|---------|
| **npm/yarn** | Migrar vendors a package manager | 🟢 Medio |
| **Migraciones** | Sistema de migraciones de BD | 🟢 Medio |
| **Query Builder** | Mejorar ORM con query builder | 🟢 Medio |
| **Logs centralizados** | Usar Monolog para logs | 🟢 Medio |

### Prioridad Baja

| Mejora | Descripción | Impacto |
|--------|-------------|---------|
| **CI/CD** | Integración continua | 🔵 Bajo |
| **API REST** | Mejorar endpoints REST | 🔵 Bajo |
| **Documentación API** | Swagger/OpenAPI | 🔵 Bajo |
| **Docker** | Contenerización | 🔵 Bajo |

---

## 🎯 Próximos Pasos

Ahora que sabés cómo extender el sistema:

1. 📑 **[Anexos](14-anexos.md)** - Glosario y referencias
2. 📖 [README Principal](../README.md) - Volver al inicio
3. 🚀 ¡Comenzar a desarrollar!

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Crear Módulos | [Ver Sección 07](07-modulos.md) |
| 🏗️ Arquitectura | [Ver Sección 04](04-arquitectura.md) |
| 📦 Composer | [getcomposer.org](https://getcomposer.org/) |
| 📐 PSR Standards | [php-fig.org](https://www.php-fig.org/psr/) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Seguridad](12-seguridad.md) | **Sección siguiente:** [Anexos](14-anexos.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
