# 06 - Interfaz Gentella

> Conocé la integración del template Gentella Admin en openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

**Gentelella** es un template admin gratuito basado en Bootstrap 4 que proporciona una interfaz profesional y completa para paneles de administración y dashboards backend.

### ¿Qué es Gentella?

Gentelella Admin es un template **gratuito** que utiliza los estilos predeterminados de Bootstrap 4 junto con una variedad de potentes plugins y herramientas jQuery para crear un framework poderoso para crear paneles de administración o dashboards backend.

### Características Principales

| Característica | Descripción |
|----------------|-------------|
| 🎨 **Bootstrap 4** | Framework CSS más popular |
| 📱 **Responsive** | Adaptable a todos los dispositivos |
| 🧩 **63+ Librerías** | Plugins jQuery integrados |
| 🎯 **Dashboard Ready** | Componentes para paneles admin |
| 🌐 **Multi-idoma** | Soporte para RTL (Right-to-Left) |
| 🚀 **Gratuito** | Licencia MIT (Colorlib) |

---

## 🎨 Integración en openMulita Piloto

### Estructura de Integración

```
web/
├── 📁 templatePHP/                    # Plantillas Gentella adaptadas
│   ├── 📁 generico/                   # Plantillas genéricas
│   │   ├── form_inicio.php            # Login
│   │   ├── menu_superior.php          # Menú superior
│   │   ├── proximamente.php           # Página "Próximamente"
│   │   ├── sistema_modal_validador_ficha.php
│   │   ├── sistema_template_tabla_generica.php
│   │   └── sistema_template_tabla_mini.php
│   └── 📁 sistema/                    # Plantillas del módulo sistema
│       └── menu_izquierda.php         # Menú lateral
│
├── 📁 vendors/                        # Librerías Gentella (63 directorios)
├── 📁 build/                          # Assets compilados
│   ├── 📁 css/
│   │   └── custom.css                 # CSS personalizado
│   └── 📁 js/
│       └── custom.js                  # JS personalizado
│
├── 📁 src/                            # Código fuente assets
├── 📁 css/                            # CSS personalizado openMulita
├── 📁 js/                             # JS personalizado openMulita
├── 📁 imagenes/                       # Recursos gráficos
│
└── 📄 interface.php                   # Interface principal
```

### Versiones y Modificaciones

| Aspecto | Gentella Original | openMulita Piloto |
|---------|-------------------|-------------------|
| **Versión** | Latest (Colorlib) | Integración personalizada |
| **Bootstrap** | 4.x | 4.x |
| **Estructura** | HTML estático | PHP dinámico |
| **Menú** | Estático | Dinámico (desde BD) |
| **Templates** | .html | .php |
| **Personalización** | Mínima | Extensa (logo, colores, componentes) |

---

## 🏗️ Estructura de Plantillas

### Interface Principal (`web/interface.php`)

**Propósito:** Layout base que carga todos los componentes de Gentella.

**Estructura:**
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
        <!-- Meta tags -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>OpenMulita</title>
        
        <!-- Favicon -->
        <link rel="shortcut icon" href="archivos/imagenes/estaticas/logos/logo_mulita_sinTexto.ico">
        
        <!-- Bootstrap -->
        <link href="web/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link href="web/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        
        <!-- Custom Theme Style -->
        <link href="web/build/css/custom.css" rel="stylesheet">
        
        <!-- Select2 -->
        <link href="web/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
        
        <!-- iCheck -->
        <link href="web/vendors/iCheck/skins/flat/orange.css" rel="stylesheet">
        
        <!-- DataTables -->
        <link href="web/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        
        <!-- Tinymce -->
        <script src='web/vendors/tinymce/js/tinymce/tinymce.min.js'></script>
        
        <!-- Script anti-retroceso -->
        <script type="text/javascript">
            function deshabilitaRetroceso(){
                window.location.hash="no-back-button";
                window.location.hash="Again-No-back-button";
                window.onhashchange=function(){
                    window.location.hash="no-back-button";
                }
            }
        </script>
    </head>
    
    <body class="nav-md" onload="deshabilitaRetroceso()">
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
        <script src="web/vendors/jquery/dist/jquery.min.js"></script>
        <script src="web/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <script src="web/build/js/custom.js"></script>
    </body>
</html>
```

**Componentes que carga:**
- ✅ Meta tags y configuración HTML
- ✅ CSS de Bootstrap 4
- ✅ Font Awesome (iconos)
- ✅ Estilos personalizados de Gentella
- ✅ Plugins adicionales (Select2, iCheck, DataTables)
- ✅ Editor Tinymce
- ✅ Scripts JavaScript

---

### Menú Lateral (`web/templatePHP/sistema/menu_izquierda.php`)

**Propósito:** Menú de navegación lateral izquierdo con la estructura de Gentella.

**Estructura Gentella:**
```html
<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        
        <!-- Logo del sitio -->
        <div class="navbar nav_title" style="border: 0; background-color:#19a1b7">
            <a href="sistema.php" class="site_title">
                <img alt="" src="archivos/imagenes/estaticas/logos/logo_mulita_sinTexto.jpg" 
                     width="50" height="50"/>
                <span>OpenMulita</span>
            </a>
        </div>
        
        <div class="clearfix"></div>
        
        <!-- Perfil del usuario -->
        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="<?php echo $rutaAvatar; ?>" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Bienvenido,</span>
                <h2><?php echo $_SESSION['UUSER']; ?></h2>
            </div>
        </div>
        
        <!-- Menú de navegación -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <ul class="nav side-menu">
                    <!-- Items del menú generados dinámicamente -->
                    <li>
                        <form action="sistema.php" method="POST">
                            <input type='hidden' name='modulo' value='integraciones'>
                            <input type='hidden' name='gestion' value='base'>
                            <input type='hidden' name='formulario' value='dashboard'>
                            <button class='btn btn-link'>
                                <i class='fa fa-home'></i> Inicio
                            </button>
                        </form>
                    </li>
                    <!-- Más items... -->
                </ul>
            </div>
        </div>
        
    </div>
</div>
```

**Características:**
- ✅ Logo personalizado de openMulita
- ✅ Perfil de usuario con avatar
- ✅ Menú generado dinámicamente desde módulos
- ✅ Forms POST para navegación (seguridad)
- ✅ Iconos Font Awesome
- ✅ Scroll independiente

---

### Formulario de Login (`web/templatePHP/generico/form_inicio.php`)

**Propósito:** Pantalla de inicio de sesión con diseño Gentella.

**Estructura:**
```html
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>OpenMulita - Login</title>
        
        <!-- Bootstrap -->
        <link href="web/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link href="web/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        
        <!-- Custom Theme Style -->
        <link href="web/build/css/custom.css" rel="stylesheet">
    </head>
    
    <body class="login">
        <div>
            <a class="hiddenanchor" id="signup"></a>
            <a class="hiddenanchor" id="signin"></a>
            
            <div class="login_wrapper">
                <div class="animate form login_form">
                    <section class="login_content">
                        <form action="index.php" method="POST">
                            <h1>Iniciar Sesión</h1>
                            
                            <div>
                                <input type="text" name="txtNombre" 
                                       class="form-control" placeholder="Usuario" />
                            </div>
                            
                            <div>
                                <input type="password" name="passClave" 
                                       class="form-control" placeholder="Contraseña" />
                            </div>
                            
                            <div>
                                <button type="submit" class="btn btn-default submit">
                                    Ingresar
                                </button>
                                <a class="reset_pass" href="#">¿Olvidaste tu contraseña?</a>
                            </div>
                            
                            <div class="clearfix"></div>
                            
                            <div class="separator">
                                <p class="change_link">
                                    ¿Nuevo en el sistema? Contacta al administrador
                                </p>
                                
                                <div class="clearfix"></div>
                                <br />
                                
                                <div>
                                    <h1>
                                        <img src="archivos/imagenes/estaticas/logos/logo_mulita_sinTexto.jpg" 
                                             width="50" height="50"/> 
                                        OpenMulita
                                    </h1>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </body>
</html>
```

**Características:**
- ✅ Diseño centrado tipo tarjeta
- ✅ Animaciones de entrada
- ✅ Icono de openMulita
- ✅ Enlace de recuperación de contraseña
- ✅ Responsive

---

## 🎨 Componentes Disponibles

### 1. Formularios

#### Formulario Estándar Gentella

```html
<div class="x_panel">
    <div class="x_title">
        <h2>Título del Formulario</h2>
        <div class="clearfix"></div>
    </div>
    
    <div class="x_content">
        <form class="form-horizontal form-label-left">
            
            <!-- Campo de texto -->
            <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">
                    Nombre <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6">
                    <input type="text" name="txtNombre" 
                           class="form-control" required="required">
                </div>
            </div>
            
            <!-- Select -->
            <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">
                    Estado
                </label>
                <div class="col-md-6 col-sm-6">
                    <select class="form-control" name="selEstado">
                        <option value="">Seleccione...</option>
                        <option value="1">Activo</option>
                        <option value="2">Inactivo</option>
                    </select>
                </div>
            </div>
            
            <!-- Textarea -->
            <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">
                    Descripción
                </label>
                <div class="col-md-6 col-sm-6">
                    <textarea class="form-control" name="txtDescripcion" 
                              rows="4"></textarea>
                </div>
            </div>
            
            <!-- Botones -->
            <div class="ln_solid"></div>
            <div class="item form-group">
                <div class="col-md-6 col-sm-6 offset-md-3">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-primary">Cancelar</button>
                </div>
            </div>
            
        </form>
    </div>
</div>
```

**Componentes de formulario disponibles:**

| Componente | Clase | Descripción |
|------------|-------|-------------|
| Input texto | `form-control` | Campos de texto estándar |
| Select | `form-control` | Selects simples |
| Select2 | `select2` | Selects con búsqueda |
| Textarea | `form-control` | Áreas de texto |
| Checkbox | `iCheck` | Checkboxes personalizados |
| Radio | `iCheck` | Radio buttons personalizados |
| Datepicker | `daterangepicker` | Selector de fechas |
| File upload | `dropzone` | Upload con drag & drop |
| WYSIWYG | `tinymce` | Editor de texto rico |
| Input mask | `jquery.inputmask` | Máscaras de entrada |
| Slider | `ion.rangeSlider` | Sliders de rango |
| Tags | `jquery.tagsinput` | Input de tags |

---

### 2. Tablas de Datos (DataTables)

#### Tabla Estándar Gentella

```html
<div class="x_panel">
    <div class="x_title">
        <h2>Tabla de Datos</h2>
        <div class="clearfix"></div>
    </div>
    
    <div class="x_content">
        <table class="table table-striped table-bordered" id="datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Usuario Ejemplo</td>
                    <td>usuario@ejemplo.com</td>
                    <td><span class="badge badge-success">Activo</span></td>
                    <td>
                        <button class="btn btn-primary btn-sm">
                            <i class="fa fa-edit"></i> Editar
                        </button>
                        <button class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i> Eliminar
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Inicialización DataTable -->
<script>
    $(document).ready(function() {
        $('#datatable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json"
            },
            "responsive": true,
            "lengthChange": true,
            "pageLength": 10,
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
    });
</script>
```

**Características de DataTables:**
- ✅ Búsqueda integrada
- ✅ Paginación automática
- ✅ Ordenamiento por columnas
- ✅ Botones de exportación (PDF, Excel, CSV, Print)
- ✅ Responsive
- ✅ Idioma español

---

### 3. Calendarios (FullCalendar)

```html
<div class="x_panel">
    <div class="x_title">
        <h2>Calendario</h2>
        <div class="clearfix"></div>
    </div>
    
    <div class="x_content">
        <div id='calendar'></div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            defaultDate: new Date(),
            navLinks: true,
            editable: true,
            eventLimit: true,
            events: [
                {
                    title: 'Evento 1',
                    start: '2026-03-26',
                    color: '#19a1b7'
                },
                // Más eventos...
            ]
        });
    });
</script>
```

---

### 4. Gráficos

#### Chart.js

```html
<canvas id="miGrafico"></canvas>

<script>
    var ctx = document.getElementById('miGrafico');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Enero', 'Febrero', 'Marzo', 'Abril'],
            datasets: [{
                label: 'Ventas 2026',
                data: [12, 19, 3, 5],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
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
</script>
```

**Tipos de gráficos disponibles:**

| Tipo | Librería | Uso |
|------|----------|-----|
| Barras | Chart.js | Comparaciones |
| Líneas | Chart.js, Morris.js | Tendencias |
| Circular | Chart.js, easyPieChart | Porcentajes |
| Área | Flot, Morris.js | Series temporales |
| Gauge | gauge.js | Medidores |
| ECharts | ECharts | Gráficos avanzados |

---

### 5. Notificaciones (PNotify)

```javascript
// Notificación de éxito
new PNotify({
    title: 'Éxito',
    text: 'Operación realizada correctamente',
    type: 'success',
    styling: 'bootstrap3'
});

// Notificación de error
new PNotify({
    title: 'Error',
    text: 'Ha ocurrido un error',
    type: 'error',
    styling: 'bootstrap3'
});

// Notificación de información
new PNotify({
    title: 'Información',
    text: 'Mensaje informativo',
    type: 'info',
    styling: 'bootstrap3'
});

// Notificación de advertencia
new PNotify({
    title: 'Advertencia',
    text: 'Mensaje de advertencia',
    type: 'warning',
    styling: 'bootstrap3'
});
```

---

### 6. Validación de Formularios (Parsley)

```html
<form data-parsley-validate>
    <div class="form-group">
        <label>Nombre *</label>
        <input type="text" class="form-control" 
               name="nombre" 
               required
               data-parsley-trigger="keyup"
               data-parsley-minlength="3"
               data-parsley-minlength-message="Mínimo 3 caracteres">
    </div>
    
    <div class="form-group">
        <label>Email *</label>
        <input type="email" class="form-control" 
               name="email" 
               required
               data-parsley-trigger="blur"
               data-parsley-error-message="Email inválido">
    </div>
    
    <div class="form-group">
        <label>Contraseña *</label>
        <input type="password" class="form-control" 
               name="password" 
               required
               data-parsley-minlength="6"
               data-parsley-pattern="^[A-Za-z0-9]+$"
               data-parsley-error-message="Mínimo 6 caracteres, solo letras y números">
    </div>
    
    <button type="submit" class="btn btn-primary">Enviar</button>
</form>
```

**Validaciones disponibles:**

| Validación | Atributo | Descripción |
|------------|----------|-------------|
| Requerido | `required` | Campo obligatorio |
| Email | `type="email"` | Formato de email |
| Longitud mínima | `data-parsley-minlength` | Mínimo de caracteres |
| Longitud máxima | `data-parsley-maxlength` | Máximo de caracteres |
| Pattern | `data-parsley-pattern` | Expresión regular |
| Igualdad | `data-parsley-equalto` | Comparar campos |
| Número | `data-parsley-type="number"` | Valor numérico |
| Rango | `data-parsley-range` | Rango de valores |

---

## 🎨 Personalización de Estilos

### CSS Personalizado (`web/build/css/custom.css`)

**Propósito:** Overrides y personalizaciones específicas de openMulita.

**Ejemplos de personalización:**

```css
/* Color corporativo openMulita */
.site_title {
    background-color: #19a1b7 !important;
}

.btn-primary {
    background-color: #19a1b7;
    border-color: #19a1b7;
}

.btn-primary:hover {
    background-color: #158a9e;
    border-color: #158a9e;
}

/* Logo en menú lateral */
.navbar.nav_title {
    background-color: #19a1b7;
}

/* Tiles personalizados */
.tile_count .tile_stats_count {
    border-left: 3px solid #19a1b7;
}

/* Badges personalizados */
.badge-success {
    background-color: #28a745;
}

.badge-warning {
    background-color: #ffc107;
    color: #212529;
}

.badge-danger {
    background-color: #dc3545;
}
```

### Colores Corporativos openMulita

| Color | Hex | Uso |
|-------|-----|-----|
| **Primario** | `#19a1b7` | Botones, enlaces, logo |
| **Hover** | `#158a9e` | Hover de botones |
| **Éxito** | `#28a745` | Estados activos |
| **Advertencia** | `#ffc107` | Estados pendientes |
| **Peligro** | `#dc3545` | Estados inactivos/error |

---

## 🧩 Plugins y Librerías JavaScript

### Librerías Principales

| Librería | Versión | Propósito |
|----------|---------|-----------|
| **jQuery** | 3.x | Base JavaScript |
| **Bootstrap** | 4.x | Framework CSS/JS |
| **Font Awesome** | 5.x | Iconos |
| **Select2** | 4.x | Selects con búsqueda |
| **DataTables** | 1.10.x | Tablas avanzadas |
| **FullCalendar** | 3.x | Calendarios |
| **Chart.js** | 2.x | Gráficos |
| **Parsley** | 2.x | Validación de formularios |
| **PNotify** | 4.x | Notificaciones |
| **Tinymce** | 5.x | Editor WYSIWYG |
| **Dropzone** | 5.x | Upload de archivos |
| **iCheck** | 1.x | Checkboxes personalizados |
| **Moment.js** | 2.x | Manipulación de fechas |
| **Date Range Picker** | 3.x | Selector de rango de fechas |
| **Ion.RangeSlider** | 2.x | Sliders de rango |

### Inicialización de Plugins

```javascript
$(document).ready(function() {
    
    // Inicializar Select2
    $('.select2').select2({
        placeholder: "Seleccione...",
        allowClear: true
    });
    
    // Inicializar iCheck
    $('input.flat').iCheck({
        checkboxClass: 'icheckbox_flat-green',
        radioClass: 'iradio_flat-green'
    });
    
    // Inicializar Parsley
    $('form').parsley();
    
    // Inicializar DataTables
    $('#datatable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json'
        }
    });
    
    // Inicializar Tinymce
    tinymce.init({
        selector: 'textarea.tinymce',
        height: 300,
        plugins: 'link image code',
        toolbar: 'undo redo | styleselect | bold italic | link image | code'
    });
    
});
```

---

## 📱 Responsive Design

### Breakpoints de Bootstrap 4

| Breakpoint | Ancho | Clase |
|------------|-------|-------|
| **Extra small** | < 576px | `col-` |
| **Small** | ≥ 576px | `col-sm-` |
| **Medium** | ≥ 768px | `col-md-` |
| **Large** | ≥ 992px | `col-lg-` |
| **Extra large** | ≥ 1200px | `col-xl-` |

### Ejemplo de Layout Responsive

```html
<div class="row">
    <!-- Columna que ocupa todo en móvil, mitad en desktop -->
    <div class="col-12 col-md-6">
        <div class="x_panel">
            <div class="x_content">
                Contenido 1
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6">
        <div class="x_panel">
            <div class="x_content">
                Contenido 2
            </div>
        </div>
    </div>
</div>
```

---

## 🔧 Componentes Adicionales

### Tiles (Tarjetas de Estadísticas)

```html
<div class="row top_tiles">
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Total Usuarios</span>
        <span class="tile_count_number">1,234</span>
        <span class="tile_count_desc">
            <span class="count_up"><i class="fa fa-arrow-up"></i> 15%</span> vs mes anterior
        </span>
    </div>
    
    <div class="col-md-3 tile tile_count">
        <span class="tile_count_label">Ventas</span>
        <span class="tile_count_number">$56,789</span>
        <span class="tile_count_desc">
            <span class="count_down"><i class="fa fa-arrow-down"></i> 5%</span> vs mes anterior
        </span>
    </div>
</div>
```

### Progress Bars

```html
<div class="progress progress_sm">
    <div class="progress-bar bg-success" role="progressbar" 
         style="width: 75%" aria-valuenow="75" aria-valuemin="0" 
         aria-valuemax="100"></div>
</div>

<div class="progress progress_sm">
    <div class="progress-bar bg-warning" role="progressbar" 
         style="width: 50%"></div>
</div>

<div class="progress progress_sm">
    <div class="progress-bar bg-danger" role="progressbar" 
         style="width: 25%"></div>
</div>
```

### Badges (Etiquetas)

```html
<span class="badge badge-success">Activo</span>
<span class="badge badge-warning">Pendiente</span>
<span class="badge badge-danger">Inactivo</span>
<span class="badge badge-info">Información</span>
<span class="badge badge-secondary">Secundario</span>
```

---

## 🎯 Próximos Pasos

Ahora que conocés la interfaz Gentella:

1. 💻 **[Sistema de Módulos](07-modulos.md)** - Creá tus propios módulos
2. 👤 **[Usuarios y Permisos](09-usuarios.md)** - Gestión de acceso
3. 🛠️ **[Desarrollo y Extensión](13-desarrollo.md)** - Personalizá la interfaz

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 🎨 Gentella Demo | [Ver demo](https://colorlib.com/polygon/gentelella/index.html) |
| 📖 Gentella Docs | [Documentación oficial](https://colorlibhq.github.io/gentelella/) |
| 📦 Gentella GitHub | [Repositorio](https://github.com/puikinsh/gentelella) |
| 🎨 Bootstrap 4 | [Documentación](https://getbootstrap.com/docs/4.0/) |
| 🖼️ Font Awesome | [Iconos](https://fontawesome.com/icons) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Estructura de Directorios](05-estructura.md) | **Sección siguiente:** [Sistema de Módulos](07-modulos.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
