# 07 - Sistema de Módulos

> Aprendé a crear y gestionar módulos en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

El **sistema de módulos** es el corazón de openMulita Piloto. Cada funcionalidad del sistema está organizada en módulos independientes que siguen una estructura MVC consistente.

### ¿Qué es un Módulo?

Un **módulo** es una unidad funcional independiente que contiene:
- ✅ Controladores (lógica de negocio)
- ✅ Modelos (acceso a datos)
- ✅ Vistas (presentación)
- ✅ Recursos propios (JS, CSS, imágenes)
- ✅ Configuraciones específicas

### Módulos Incluidos

| Módulo | Propósito | Estado |
|--------|-----------|--------|
| **sistema** | Core del sistema (usuarios, permisos, configuraciones) | ✅ Completo |
| **perfil** | Gestión de perfil de usuario | ✅ Completo |
| **integraciones** | Conexiones con sistemas externos | ⚠️ Básico |

---

## 📁 Estructura Estándar de un Módulo

### Estructura de Directorios

```
modulos/[nombre_modulo]/
│
├── 📁 PHP/
│   ├── 📁 controladores/        # Controladores del módulo
│   │   └── [modulo]_[gestion]_controlador.php
│   │
│   ├── 📁 modelos/              # Modelos del módulo
│   │   └── [modulo]_[modelo]_modelo.php
│   │
│   ├── 📁 vistas/               # Vistas (templates PHP)
│   │   └── [modulo]_[vista].php
│   │
│   ├── 📁 entradas/             # Validaciones de entrada
│   ├── 📁 orm/                  # ORM personalizado (si corresponde)
│   ├── 📁 ajax/                 # Endpoints AJAX específicos
│   └── 📁 log/                  # Logs del módulo
│
├── 📁 JS/                       # JavaScript específico
│   └── [modulo]_[archivo].js
│
├── 📁 imagenes/                 # Imágenes del módulo
├── 📁 XML/                      # Configuraciones XML (idiomas, formularios)
└── 📁 log/                      # Logs de ejecución
```

### Convenciones de Nombres

| Elemento | Convención | Ejemplo |
|----------|------------|---------|
| **Controlador** | `[modulo]_[gestion]_controlador.php` | `sistema_usuarios_controlador.php` |
| **Modelo** | `[modulo]_[modelo]_modelo.php` | `sistema_usuarios_modelo.php` |
| **Vista** | `[modulo]_[vista].php` | `sistema_usuarios_ficha.php` |
| **Método de acción** | `accion_[nombre]()` | `accion_usuariosGuardar()` |
| **Clase** | `[modulo]_[gestion]_controlador` | `sistema_usuarios_controlador` |

---

## 🛠️ Creación de un Nuevo Módulo

### Paso 1: Crear la Estructura de Directorios

```bash
# Navegar al directorio de módulos
cd modulos/

# Crear directorio del nuevo módulo (ej: "productos")
mkdir productos

# Crear estructura interna
cd productos
mkdir -p PHP/controladores
mkdir -p PHP/modelos
mkdir -p PHP/vistas
mkdir -p PHP/entradas
mkdir -p PHP/log
mkdir -p JS
mkdir -p imagenes
mkdir -p XML
mkdir -p log
```

**Estructura resultante:**
```
modulos/productos/
├── 📁 PHP/
│   ├── 📁 controladores/
│   ├── 📁 modelos/
│   ├── 📁 vistas/
│   ├── 📁 entradas/
│   └── 📁 log/
├── 📁 JS/
├── 📁 imagenes/
├── 📁 XML/
└── 📁 log/
```

---

### Paso 2: Crear el Controlador

**Archivo:** `modulos/productos/PHP/controladores/productos_productos_controlador.php`

```php
<?php
/**
 * Controlador de Productos
 * 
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
        // Validar datos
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

### Paso 3: Crear el Modelo

**Archivo:** `modulos/productos/PHP/modelos/productos_productos_modelo.php`

```php
<?php
/**
 * Modelo de Productos
 * 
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
    protected $idEstado;
    protected $imagen;
    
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
        $this->idEstado     = $this->validarEntrada($producto, 'idEstado');
        $this->imagen       = $this->validarEntrada($producto, 'imagen');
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
            $this->nombreEstado = $resultado['se_nombreEstado'];
            $this->idEstado     = $resultado['pp_idEstado'];
        }
    }
    
    /**
     * Ingresar nuevo producto
     */
    public function ingresar() {
        $this->idEstado = 1; // Activo por defecto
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
        if(isset($filtros['limite']) && $filtros['limite'] > 0 
           && isset($filtros['pagina']) && $filtros['pagina'] > 0) {
            $pagina = ($filtros['pagina'] - 1) * $filtros['limite'];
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

### Paso 4: Crear las Vistas

#### Vista: Dashboard (`modulos/productos/PHP/vistas/productos_dashboard.php`)

```php
<?php
include("configuracion/globales.php");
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
                        <span class="tile_count_number"><?php echo $totalProductos; ?></span>
                        <span class="tile_count_desc">
                            <span class="count_up"><i class="fa fa-arrow-up"></i> 10%</span> vs mes anterior
                        </span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Productos Activos</span>
                        <span class="tile_count_number"><?php echo $productosActivos; ?></span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Valor en Stock</span>
                        <span class="tile_count_number">$<?php echo $valorStock; ?></span>
                    </div>
                    
                    <div class="col-md-3 tile tile_count">
                        <span class="tile_count_label">Categorías</span>
                        <span class="tile_count_number"><?php echo $totalCategorias; ?></span>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Productos por Categoría</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <canvas id="graficoCategorias"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Stock por Producto</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <canvas id="graficoStock"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Gráfico de categorías
    var ctxCategorias = document.getElementById('graficoCategorias');
    new Chart(ctxCategorias, {
        type: 'doughnut',
        data: {
            labels: ['Electrónica', 'Ropa', 'Hogar', 'Otros'],
            datasets: [{
                data: [30, 25, 20, 25],
                backgroundColor: ['#19a1b7', '#28a745', '#ffc107', '#dc3545']
            }]
        }
    });
    
    // Gráfico de stock
    var ctxStock = document.getElementById('graficoStock');
    new Chart(ctxStock, {
        type: 'bar',
        data: {
            labels: ['Producto A', 'Producto B', 'Producto C', 'Producto D'],
            datasets: [{
                label: 'Stock',
                data: [100, 150, 80, 200],
                backgroundColor: '#19a1b7'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
```

---

#### Vista: Tabla de Productos (`modulos/productos/PHP/vistas/productos_productos_tabla.php`)

```php
<?php
include("configuracion/globales.php");
include_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

$objProducto = new productos_productos_modelo();
$objProducto->constructor($this->arrayDatos, $this->idUsuario);

// Cargar textos del idioma
$xmlFormulario = $objProducto->cargarIdioma($MODULO, $IDIOMA);
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Listado de Productos</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li>
                        <form method="POST" action="sistema.php" class="btn-group">
                            <input type="hidden" name="modulo" value="<?=$MODULO?>">
                            <input type="hidden" name="gestion" value="<?=$GESTION?>">
                            <input type="hidden" name="formulario" value="productoFicha">
                            <input type="hidden" name="idFicha" value="0">
                            <button type="submit" class="btn btn-primary">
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
                        <?php
                        $lista = $objProducto->listar();
                        foreach($lista['registros'] as $producto) {
                        ?>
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
                                    <input type="hidden" name="modulo" value="<?=$MODULO?>">
                                    <input type="hidden" name="gestion" value="<?=$GESTION?>">
                                    <input type="hidden" name="formulario" value="productoFicha">
                                    <input type="hidden" name="idFicha" value="<?=$producto['idRegistro']?>">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                </form>
                                
                                <button class="btn btn-success btn-sm" 
                                        onclick="modalValidadorClave('productoActivar','<?=$producto['idRegistro']?>','Activar Producto')">
                                    <i class="fa fa-arrow-up"></i>
                                </button>
                                
                                <button class="btn btn-warning btn-sm" 
                                        onclick="modalValidadorClave('productoDesactivar','<?=$producto['idRegistro']?>','Desactivar Producto')">
                                    <i class="fa fa-arrow-down"></i>
                                </button>
                                
                                <button class="btn btn-danger btn-sm" 
                                        onclick="modalValidadorClave('productoBorrar','<?=$producto['idRegistro']?>','Eliminar Producto')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#datatable-productos').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json"
        },
        "responsive": true,
        "lengthChange": true,
        "pageLength": 10,
        "buttons": ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});
</script>
```

---

#### Vista: Ficha de Producto (`modulos/productos/PHP/vistas/productos_producto_ficha.php`)

```php
<?php
include("configuracion/globales.php");
include_once("modulos/productos/PHP/modelos/productos_productos_modelo.php");

$objProducto = new productos_productos_modelo();

if(isset($IDFICHA) && $IDFICHA > 0) {
    $objProducto->cargar($IDFICHA);
    $titulo = "Editar Producto #" . $IDFICHA;
} else {
    $titulo = "Nuevo Producto";
}

$xmlFormulario = $objProducto->cargarIdioma($MODULO, $IDIOMA);
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><?=$titulo?></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li>
                        <form method="POST" action="sistema.php" class="btn-group">
                            <input type="hidden" name="modulo" value="<?=$MODULO?>">
                            <input type="hidden" name="gestion" value="<?=$GESTION?>">
                            <input type="hidden" name="formulario" value="productosListar">
                            <button type="submit" class="btn btn-link">
                                <i class="fa fa-list"></i> Volver al listado
                            </button>
                        </form>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                <form method="POST" action="sistema.php" class="form-horizontal form-label-left" 
                      data-parsley-validate enctype="multipart/form-data">
                    
                    <input type="hidden" name="modulo" value="<?=$MODULO?>">
                    <input type="hidden" name="gestion" value="<?=$GESTION?>">
                    <input type="hidden" name="formulario" value="productoFicha">
                    <input type="hidden" name="idFicha" value="<?=$IDFICHA?>">
                    <input type="hidden" name="idRegistro" value="<?=$objProducto->obtenerID()?>">
                    
                    <!-- Nombre -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Nombre <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="text" name="txtNombre" 
                                   class="form-control" 
                                   value="<?=$objProducto->obtenerNombre()?>"
                                   required
                                   data-parsley-minlength="3"
                                   data-parsley-trigger="keyup">
                        </div>
                    </div>
                    
                    <!-- Descripción -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Descripción
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <textarea name="txtDescripcion" 
                                      class="form-control" 
                                      rows="4"><?=$objProducto->obtenerDescripcion()?></textarea>
                        </div>
                    </div>
                    
                    <!-- Precio y Stock -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Precio <span class="required">*</span>
                        </label>
                        <div class="col-md-3 col-sm-3">
                            <input type="number" name="txtPrecio" 
                                   class="form-control" 
                                   value="<?=$objProducto->obtenerPrecio()?>"
                                   step="0.01"
                                   required>
                        </div>
                        
                        <label class="col-form-label col-md-1 col-sm-1 label-align">
                            Stock
                        </label>
                        <div class="col-md-2 col-sm-2">
                            <input type="number" name="txtStock" 
                                   class="form-control" 
                                   value="<?=$objProducto->obtenerStock()?>">
                        </div>
                    </div>
                    
                    <!-- Categoría -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Categoría
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <select class="form-control select2" name="selIdCategoria">
                                <option value="">Seleccione...</option>
                                <option value="1" <?=($objProducto->obtenerIdCategoria()==1)?'selected':''?>>Electrónica</option>
                                <option value="2" <?=($objProducto->obtenerIdCategoria()==2)?'selected':''?>>Ropa</option>
                                <option value="3" <?=($objProducto->obtenerIdCategoria()==3)?'selected':''?>>Hogar</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Imagen -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Imagen
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="file" name="fileImagen" class="form-control" accept="image/*">
                            <?php if($objProducto->obtenerImagen() != ''): ?>
                                <img src="archivos/imagenes/productos/<?=$objProducto->obtenerImagen()?>.jpg" 
                                     class="img-thumbnail" style="margin-top:10px; width:100px;">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Botones -->
                    <div class="ln_solid"></div>
                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-3">
                            <button type="submit" name="accion" value="productoIngresar" 
                                    class="btn btn-success">
                                <i class="fa fa-save"></i> Guardar
                            </button>
                            <button type="button" class="btn btn-primary" 
                                    onclick="window.history.back()">
                                <i class="fa fa-times"></i> Cancelar
                            </button>
                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Inicializar Select2
    $('.select2').select2({
        placeholder: "Seleccione...",
        allowClear: true
    });
    
    // Inicializar Parsley
    $('form').parsley();
});
</script>
```

---

## 🔗 Registro del Módulo en el Sistema

### Agregar al Menú

Editá `web/templatePHP/sistema/menu_izquierda.php` y agregá:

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

## 📊 Ejemplo Completo: Módulo de Usuarios

### Estructura del Módulo Sistema (Usuarios)

```
modulos/sistema/
├── 📁 PHP/
│   ├── 📁 controladores/
│   │   ├── sistema_sistema_controlador.php      ← Controlador base
│   │   ├── sistema_usuarios_controlador.php     ← Controlador de usuarios
│   │   └── sistema_usuariosCategorias_controlador.php
│   │
│   ├── 📁 modelos/
│   │   ├── sistema_sistema_modelo.php           ← Modelo base (padre)
│   │   ├── sistema_usuarios_modelo.php          ← Modelo de usuarios
│   │   ├── sistema_usuariosCategorias_modelo.php
│   │   ├── sistema_permisos_modelo.php
│   │   └── ...
│   │
│   └── 📁 vistas/
│       ├── sistema_dashboard.php
│       ├── sistema_usuarios_ficha.php
│       ├── sistema_usuarios_tabla.php
│       └── ...
```

### Controlador de Ejemplo: `sistema_usuarios_controlador.php`

```php
<?php
/**
 * Controlador de Usuarios
 * Gestiona el comportamiento de usuarios y sus categorías
 */

require_once("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
require_once("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
require_once("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");

class sistema_usuarios_controlador extends sistema_sistema_controlador {
    
    public function accion_usuariosIngresar() {
        if(isset($this->arrayDatos['nombre']) && $this->arrayDatos['nombre'] != "") {
            $objUsuario = new sistema_usuarios_modelo();
            $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
            $this->respuesta = $objUsuario->ingresar();
        }
        $this->renderFormularios();
    }
    
    public function accion_usuariosModificar() {
        $objUsuario = new sistema_usuarios_modelo();
        $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
        $this->respuesta = $objUsuario->guardar();
        $this->renderFormularios();
    }
    
    public function accion_usuariosActivar() {
        $objUsuario = new sistema_usuarios_modelo();
        $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
        if($this->validadorClave($this->clave)) {
            $this->respuesta = $objUsuario->cambioEstado(2);
        } else {
            $this->respuesta = '1004';
        }
        $this->renderFormularios();
    }
    
    public function accion_usuariosDesactivar() {
        $objUsuario = new sistema_usuarios_modelo();
        $objUsuario->constructor($this->arrayDatos, $this->idUsuario);
        if($this->validadorClave($this->clave)) {
            $this->respuesta = $objUsuario->cambioEstado(3);
        } else {
            $this->respuesta = '1004';
        }
        $this->renderFormularios();
    }
    
    // ... más acciones
}
?>
```

---

## 🎯 Próximos Pasos

Ahora que sabés crear módulos:

1. 🔐 **[Usuarios y Permisos](09-usuarios.md)** - Gestión de acceso
2. 🌐 **[API y Web Services](08-api.md)** - Endpoints AJAX y REST
3. 🛠️ **[Desarrollo y Extensión](13-desarrollo.md)** - Añadir funcionalidades

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 🏗️ Arquitectura | [Ver Arquitectura](04-arquitectura.md) |
| 📁 Estructura | [Ver Estructura](05-estructura.md) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Interfaz Gentella](06-gentella.md) | **Sección siguiente:** [API y Web Services](08-api.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
