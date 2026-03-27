# 05 - Estructura de Directorios

> Conocé la organización completa del proyecto openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📁 Visión General

El proyecto openMulita Piloto sigue una **estructura organizada por capas y funcionalidades**, diseñada para facilitar el mantenimiento, la escalabilidad y la comprensión del código.

### Árbol Completo del Proyecto

```
openMulita_piloto/
│
├── 📁 _documentacion/           # Documentación del proyecto
├── 📁 _instalador/              # Scripts de instalación
├── 📁 .vscode/                  # Configuración de VS Code
├── 📁 archivos/                 # Archivos subidos por usuarios
├── 📁 configuracion/            # Configuraciones del sistema
├── 📁 librerias/                # Dependencias PHP (Composer)
├── 📁 modulos/                  # Módulos del sistema (CORE)
├── 📁 temp/                     # Archivos temporales
├── 📁 web/                      # Capa visual (CSS, JS, templates)
├── 📁 webServices/              # Servicios web
│
├── 📄 index.php                 # Punto de entrada principal
├── 📄 sistema.php               # Sistema principal
├── 📄 sistema_ajax.php          # Endpoints AJAX
├── 📄 sistema_ws.php            # Web Services
├── 📄 ws.php                    # Interface de Web Services
├── 📄 perfil.php                # Gestión de perfil
├── 📄 mulita                    # CLI del sistema
├── 📄 LICENSE                   # Licencia MIT
└── 📄 README.md                 # Documentación principal
```

---

## 🗂️ Directorios Principales

### 1️⃣ `/modulos` - Core del Sistema

**Propósito:** Contiene todos los módulos funcionales del sistema. Cada módulo es una unidad independiente que implementa una característica completa.

```
modulos/
├── 📁 sistema/                  # Módulo core (usuarios, permisos, configuraciones)
├── 📁 perfil/                   # Módulo de gestión de perfil
├── 📁 integraciones/            # Módulo de integraciones externas
└── 📄 enrutador_general.php     # Enrutador central del sistema
```

#### Estructura Estándar de un Módulo

Cada módulo sigue esta estructura:

```
[nombre_modulo]/
├── 📁 PHP/
│   ├── 📁 controladores/        # Controladores (lógica de negocio)
│   ├── 📁 modelos/              # Modelos (acceso a datos)
│   ├── 📁 vistas/               # Vistas (templates PHP)
│   ├── 📁 entradas/             # Validaciones de entrada
│   ├── 📁 orm/                  # ORM personalizado
│   ├── 📁 ajax/                 # Endpoints AJAX específicos
│   └── 📁 log/                  # Logs del módulo
├── 📁 JS/                       # JavaScript específico del módulo
├── 📁 imagenes/                 # Imágenes del módulo
├── 📁 XML/                      # Archivos XML (configuraciones, idiomas)
└── 📁 log/                      # Logs de ejecución
```

#### Módulo `sistema` (Core)

El módulo más importante del sistema:

```
modulos/sistema/
├── 📁 PHP/
│   ├── 📁 controladores/
│   │   ├── sistema_sistema_controlador.php      # Controlador principal
│   │   ├── sistema_usuarios_controlador.php     # Gestión de usuarios
│   │   ├── sistema_permisos_controlador.php     # Gestión de permisos
│   │   ├── sistema_modulos_controlador.php      # Gestión de módulos
│   │   └── ...
│   ├── 📁 modelos/
│   │   ├── sistema_sistema_modelo.php           # Modelo base (padre)
│   │   ├── sistema_usuarios_modelo.php          # Modelo de usuarios
│   │   ├── sistema_permisos_modelo.php          # Modelo de permisos
│   │   ├── sistema_usuariosTransacciones_modelo.php
│   │   ├── sistema_modulos_modelo.php
│   │   ├── sistema_gestiones_modelo.php
│   │   ├── sistema_acciones_modelo.php
│   │   └── ...
│   ├── 📁 vistas/
│   │   ├── sistema_dashboard.php                # Dashboard principal
│   │   ├── sistema_usuarios_tabla.php           # Tabla de usuarios
│   │   ├── sistema_usuarios_ficha.php           # Ficha de usuario
│   │   ├── sistema_modulos_tabla.php            # Tabla de módulos
│   │   └── ...
│   ├── 📁 orm/
│   │   ├── sistema_bases_controlador.php        # Controlador de BD
│   │   └── sistema_bases_pdoMysql_modelo.php    # Implementación PDO
│   └── 📁 ajax/
│       └── ... (endpoints AJAX)
├── 📁 JS/
├── 📁 imagenes/
├── 📁 XML/
└── 📁 log/
```

**Archivos clave del módulo sistema:**

| Archivo | Propósito |
|---------|-----------|
| `sistema_sistema_controlador.php` | Controlador principal, maneja dashboard y configuraciones |
| `sistema_usuarios_modelo.php` | Gestión completa de usuarios (login, CRUD, permisos) |
| `sistema_permisos_modelo.php` | Validación y gestión de permisos |
| `sistema_usuariosTransacciones_modelo.php` | Registro de transacciones y trazabilidad |

---

### 2️⃣ `/web` - Capa Visual

**Propósito:** Contiene todos los assets visuales, templates y componentes de interfaz de usuario.

```
web/
├── 📁 templatePHP/                # Plantillas PHP de Gentella
│   ├── 📁 generico/               # Plantillas genéricas
│   │   └── form_inicio.php        # Formulario de login
│   └── 📁 sistema/                # Plantillas del módulo sistema
│       └── menu_izquierda.php     # Menú lateral
│
├── 📁 vendors/                    # Librerías JavaScript (63 librerías)
│   ├── 📁 bootstrap/              # Bootstrap 4
│   ├── 📁 font-awesome/           # Iconos
│   ├── 📁 jquery/                 # jQuery
│   ├── 📁 Chart.js/               # Gráficos
│   ├── 📁 datatables.net/         # Tablas de datos
│   ├── 📁 select2/                # Selects mejorados
│   ├── 📁 parsleyjs/              # Validador de formularios
│   ├── 📁 fullcalendar/           # Calendarios
│   ├── 📁 pnotify/                # Notificaciones
│   └── ... (60+ librerías más)
│
├── 📁 build/                      # Archivos compilados
│   ├── 📁 css/
│   │   └── custom.css             # CSS personalizado compilado
│   └── 📁 js/
│       └── custom.js              # JS personalizado compilado
│
├── 📁 src/                        # Código fuente de assets
├── 📁 css/                        # Hojas de estilo personalizadas
├── 📁 js/                         # Scripts JavaScript personalizados
├── 📁 imagenes/                   # Recursos gráficos del sistema
├── 📁 PHP/                        # Utilidades PHP de vista
│   └── alertas_modelo.php         # Modelo de alertas/mensajes
│
├── 📄 interface.php               # Interface principal (layout base)
└── 📄 dataTable.php               # Componente de tablas de datos
```

#### Librerías JavaScript Incluidas (`vendors/`)

| Librería | Propósito | Cantidad de archivos |
|----------|-----------|---------------------|
| `bootstrap/` | Framework CSS | 4 |
| `font-awesome/` | Iconos | 3 |
| `jquery/` | Biblioteca JS | 2 |
| `datatables.net*/` | Tablas avanzadas | 6 directorios |
| `Chart.js/` | Gráficos | 1 |
| `fullcalendar/` | Calendarios | 1 |
| `select2/` | Selects con búsqueda | 1 |
| `parsleyjs/` | Validación de formularios | 1 |
| `pnotify/` | Notificaciones | 1 |
| `tinymce/` | Editor WYSIWYG | 1 |
| `dropzone/` | Upload drag & drop | 1 |
| `echarts/` | Gráficos estadísticos | 1 |
| `moment/` | Manipulación de fechas | 1 |
| `iCheck/` | Checkboxes personalizados | 1 |
| `ion.rangeSlider/` | Sliders de rango | 1 |
| `cropper/` | Recorte de imágenes | 1 |
| `bootstrap-wysiwyg/` | Editor rico | 1 |
| `validator/` | Validador HTML | 1 |
| `jquery.inputmask/` | Máscaras de input | 1 |
| `nprogress/` | Barras de progreso | 1 |
| `switchery/` | Toggles iOS | 1 |
| `skycons/` | Íconos del tiempo | 1 |
| `gauge.js/` | Medidores | 1 |
| `morris.js/` | Gráficos de líneas | 1 |
| `Flot/` | Gráficos jQuery | 1 |
| `jquery.easy-pie-chart/` | Pie charts | 1 |
| `jquery-sparkline/` | Mini gráficos | 1 |
| `jquery.tagsinput/` | Input de tags | 1 |
| `autosize/` | Auto-resize textareas | 1 |
| `jquery.hotkeys/` | Atajos de teclado | 1 |
| `jQuery-Smart-Wizard/` | Wizard de pasos | 1 |
| `bootstrap-progressbar/` | Barras de progreso | 1 |
| `mjolnic-bootstrap-colorpicker/` | Selector de colores | 1 |
| `devbridge-autocomplete/` | Autocompletado | 1 |
| `requirejs/` | Module loader | 1 |
| `raphael/` | Gráficos vectoriales | 1 |
| `pdfmake/` | Generación de PDF | 1 |
| `jszip/` | Compresión ZIP | 1 |
| `google-code-prettify/` | Syntax highlighter | 1 |
| `normalize-css/` | Reset CSS | 1 |
| `animate.css/` | Animaciones CSS | 1 |
| `transitionize/` | Transiciones CSS | 1 |
| `starrr/` | Rating de estrellas | 1 |
| `eve/` | Event manager | 1 |
| `fastclick/` | Eliminar delay touch | 1 |
| `jquery-knob/` | Knobs interactivos | 1 |
| `jquery-mousewheel/` | Soporte mousewheel | 1 |
| `malihu-custom-scrollbar/` | Scrollbars personalizados | 1 |
| `mocha/` | Testing framework | 1 |
| `carpeta sin título/` | (Sin usar) | 1 |

**Total:** 63 directorios de librerías

---

### 3️⃣ `/configuracion` - Archivos de Configuración

**Propósito:** Contiene los archivos de configuración global del sistema.

```
configuracion/
├── 📄 configuracion.php           # Configuración general (BD, rutas)
└── 📄 globales.php                # Configuraciones globales y constantes
```

#### `configuracion.php`

**Propósito:** Configuración principal de base de datos y rutas.

**Estructura:**
```php
<?php
$datosGeneral = [
    "version" => [
        "nombre" => "Piloto",
        "numero" => "0",
        "fecha" => "2018-07-04",
    ],
];

$rutasConfiguracion = [
    "base" => "../",
];

$basesDatos = [
    "MySQL" => [
        "host" => "127.0.0.1",
        "puerto" => "3306",
        "base" => "mulita_piloto_basica",
        "usuario" => "root",
        "clave" => "ServBay.dev",
    ],
];
?>
```

**Parámetros configurables:**

| Parámetro | Descripción | Valor por defecto |
|-----------|-------------|-------------------|
| `version.nombre` | Nombre de la versión | `"Piloto"` |
| `version.numero` | Número de versión | `"0"` |
| `version.fecha` | Fecha de versión | `"2018-07-04"` |
| `rutasConfiguracion.base` | Ruta base del proyecto | `"../"` |
| `basesDatos.MySQL.host` | Host de MySQL | `"127.0.0.1"` |
| `basesDatos.MySQL.puerto` | Puerto MySQL | `"3306"` |
| `basesDatos.MySQL.base` | Nombre de la BD | `"mulita_piloto_basica"` |
| `basesDatos.MySQL.usuario` | Usuario de BD | `"root"` |
| `basesDatos.MySQL.clave` | Contraseña de BD | `"ServBay.dev"` |

---

#### `globales.php`

**Propósito:** Define variables globales, constantes y configuraciones de sesión.

**Responsabilidades:**
- ✅ Iniciar sesión (`session_start()`)
- ✅ Definir variables de entorno (`$MODULO`, `$GESTION`, `$ACCION`, etc.)
- ✅ Cargar modelos base
- ✅ Configurar headers de seguridad
- ✅ Generar código de transacción
- ✅ Definir idioma por defecto

**Variables globales definidas:**

| Variable | Tipo | Propósito |
|----------|------|-----------|
| `$INTEGRACION` | String | Directorio de integración (`"modulos"`) |
| `$MODULO` | REQUEST | Módulo actual |
| `$GESTION` | REQUEST | Gestión actual |
| `$ACCION` | POST | Acción a ejecutar |
| `$FORMULARIO` | POST | Formulario a mostrar |
| `$IDIOMA` | REQUEST | Idioma (`"es"` o `"en"`) |
| `$SISUSER` | SESSION | ID de usuario en sesión |
| `$CLAVE` | POST | Contraseña |
| `$PODER` | SESSION | Nivel de permiso del usuario |
| `$CODIGOTRANSACCION` | String | Código único de transacción |
| `$FORMULARIOPRINCIPAL` | String | Formulario principal (`"sistema.php"`) |
| `$INTERFACE` | String | Interface a usar (`"interface_gt"`) |

---

### 4️⃣ `/_instalador` - Scripts de Instalación

**Propósito:** Contiene todos los scripts y configuraciones necesarias para la instalación del sistema.

```
_instalador/
├── 📁 configuracion/              # Configuración del instalador
│   └── configuracion.php          # Configuración de BD para instalación
│
├── 📁 librerias/                  # Librerías del instalador
├── 📁 log/                        # Logs de instalación
├── 📁 scripts/                    # Scripts de instalación
│   └── 0004_sistema_instalacion_configuraciones_mysql.php
│
├── 📄 instalacion_mysql.php       # Script principal de instalación
└── 📄 leame.rd                    # Instrucciones de instalación
```

#### `instalacion_mysql.php`

**Propósito:** Script principal que ejecuta la instalación de la base de datos.

**Proceso que realiza:**
1. ✅ Lee configuración desde `_instalador/configuracion/configuracion.php`
2. ✅ Conecta a MySQL
3. ✅ Crea la base de datos
4. ✅ Ejecuta scripts del directorio `scripts/`
5. ✅ Crea tablas y datos iniciales
6. ✅ Registra logs de instalación

---

### 5️⃣ `/archivos` - Documentos y Archivos Subidos

**Propósito:** Almacena todos los archivos subidos por los usuarios (imágenes, documentos, etc.).

```
archivos/
├── 📁 imagenes/
│   ├── 📁 estaticas/              # Imágenes estáticas del sistema
│   │   └── 📁 logos/              # Logos del sistema
│   └── 📁 dinamicas/              # Imágenes subidas por usuarios
│       └── 📁 [anio]/             # Organización por año
│           └── 📁 [mes]/          # Organización por mes
│               └── 📁 [dia]/      # Organización por día
│
└── 📁 documentos/                 # Documentos subidos
    └── 📁 [categoria]/            # Organización por categoría
```

**Políticas de subida:**
- 📁 Las imágenes se organizan por fecha (año/mes/día)
- 📁 Los documentos se organizan por categoría
- 🔒 El acceso debe estar restringido en producción
- ⚠️ Validar tipos de archivos permitidos

---

### 6️⃣ `/librerias` - Dependencias PHP

**Propósito:** Gestiona las dependencias PHP mediante Composer.

```
librerias/
├── 📁 vendor/                     # Dependencias instaladas (auto-generado)
├── 📄 composer.json               # Configuración de Composer
└── 📄 composer.lock               # Versions bloqueadas (auto-generado)
```

#### `composer.json`

**Contenido actual:**
```json
{
    "name": "damdelgado109/librerias",
    "authors": [
        {
            "name": "Damian Delgado",
            "email": "dam.delgado.109@gmail.com"
        }
    ],
    "require": {}
}
```

**Estado actual:**
- ✅ Composer configurado
- ⚠️ Sin dependencias externas requeridas
- 💡 Todas las funcionalidades están implementadas con código nativo/personalizado

**Para agregar dependencias:**
```bash
cd librerias
composer require [paquete]
```

---

### 7️⃣ `/temp` - Archivos Temporales

**Propósito:** Almacena archivos temporales generados durante la ejecución del sistema.

```
temp/
└── 📁 [archivos temporales]       # Generados automáticamente
```

**Usos comunes:**
- 📄 Caché de templates
- 📄 Archivos de sesión temporales
- 📄 Logs temporales
- 📄 Archivos de upload en proceso

**Mantenimiento:**
- 🧹 Limpiar periódicamente
- ⚠️ No almacenar datos críticos
- 🔒 Restringir acceso directo

---

### 8️⃣ `/webServices` - Servicios Web

**Propósito:** Contiene los endpoints y configuraciones de servicios web (API REST, SOAP, etc.).

```
webServices/
├── 📁 [servicios]                 # Endpoints de servicios
└── 📄 [configuraciones]           # Configuraciones de WS
```

**Integración con:**
- `sistema_ws.php` - Web Services del sistema
- `ws.php` - Interface de Web Services

---

### 9️⃣ `/_documentacion` - Documentación del Proyecto

**Propósito:** Contiene toda la documentación del proyecto.

```
_documentacion/
├── 📁 gentella/                   # Documentación de Gentella
│   ├── 📄 README.md               # Documentación de Gentella
│   └── 📄 LICENSE.txt             # Licencia de Gentella
│
├── 📄 README.md                   # Índice de documentación
├── 📄 planDocumentacion.md        # Plan de documentación
├── 📄 01-introduccion.md          # Introducción
├── 📄 02-licencias.md             # Licencias
├── 📄 03-instalacion.md           # Instalación
├── 📄 04-arquitectura.md          # Arquitectura
├── 📄 05-estructura.md            # Estructura (este archivo)
└── 📄 [más secciones...]          # Documentación en desarrollo
```

---

### 🔟 `/.vscode` - Configuración de VS Code

**Propósito:** Configuración del editor Visual Studio Code para el proyecto.

```
.vscode/
├── 📄 settings.json               # Configuración del workspace
└── 📄 launch.json                 # Configuración de debug (opcional)
```

---

## 📄 Archivos Raíz Importantes

### Archivos Principales del Sistema

| Archivo | Propósito | Tipo |
|---------|-----------|------|
| `index.php` | Punto de entrada, login | PHP |
| `sistema.php` | Controlador principal | PHP |
| `sistema_ajax.php` | Endpoints AJAX | PHP |
| `sistema_ws.php` | Web Services | PHP |
| `ws.php` | Interface de Web Services | PHP |
| `perfil.php` | Gestión de perfil de usuario | PHP |
| `mulita` | CLI del sistema | PHP (shell) |
| `LICENSE` | Licencia MIT | Texto |
| `README.md` | Documentación principal | Markdown |

---

#### `index.php`

**Propósito:** Punto de entrada principal de la aplicación.

**Responsabilidades:**
- ✅ Inicializar variables de usuario
- ✅ Manejar login/logout
- ✅ Iniciar sesión
- ✅ Redirigir a `sistema.php` si está autenticado

**Flujo:**
```
1. Recibe request HTTP
2. Inicializa array de usuario
3. Carga modelo de usuarios
4. Inicia sesión
5. Si hay sesión → incluye sistema.php
6. Si no hay sesión → muestra login
```

---

#### `sistema.php`

**Propósito:** Sistema principal que carga la interfaz.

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

#### `sistema_ajax.php`

**Propósito:** Maneja todas las peticiones AJAX del sistema.

**Responsabilidades:**
- ✅ Recibir peticiones AJAX
- ✅ Validar permisos
- ✅ Ejecutar acciones específicas
- ✅ Retornar respuestas JSON

---

#### `sistema_ws.php`

**Propósito:** Web Services del sistema.

**Responsabilidades:**
- ✅ Exponer métodos como servicios
- ✅ Manejar autenticación en WS
- ✅ Retornar respuestas en formato XML/JSON

---

#### `ws.php`

**Propósito:** Interface de Web Services.

**Responsabilidades:**
- ✅ Punto de entrada para WS
- ✅ Manejar diferentes formatos (SOAP, REST)
- ✅ Validar credenciales de WS

---

#### `perfil.php`

**Propósito:** Gestión de perfil de usuario.

**Responsabilidades:**
- ✅ Mostrar perfil del usuario
- ✅ Permitir modificación de datos personales
- ✅ Cambio de contraseña
- ✅ Subida de avatar

---

#### `mulita` (CLI)

**Propósito:** Interface de línea de comandos del sistema.

**Comandos disponibles:**

| Comando | Descripción |
|---------|-------------|
| `php mulita` | Inicia servidor en puerto 2015 |
| `php mulita [puerto]` | Inicia servidor en el puerto especificado |
| `php mulita -i` | Ejecuta script de instalación |
| `php mulita instalar` | Ejecuta script de instalación |
| `php mulita instalacion` | Ejecuta script de instalación |

**Código:**
```php
<?php
if(isset($argv[1])){
    if($argv[1] == "instalacion" || $argv[1] == "instalar" || $argv[1] == "-i"){
        echo("Estoy Instalalndo");
        include("_instalador/instalacion_mysql.php");
    } elseif($argv[1] == ""){
        $salida = shell_exec('php -S localhost:2015');
    } else {
        $salida = shell_exec('php -S localhost:'.$argv[1]);
    }
} else {
    echo("Corriendo mulita en 2015");
    $salida = shell_exec('php -S localhost:2015');
}
?>
```

---

## 📊 Resumen de Estructura

### Por Capa Funcional

| Capa | Directorios | Archivos |
|------|-------------|----------|
| **Presentación** | `/web` | `interface.php`, `dataTable.php` |
| **Control** | `/modulos/*/PHP/controladores` | `sistema.php`, `index.php` |
| **Modelo** | `/modulos/*/PHP/modelos` | `sistema_ajax.php`, `sistema_ws.php` |
| **Configuración** | `/configuracion` | `globales.php`, `configuracion.php` |
| **Datos** | `/archivos`, `/temp` | - |
| **Servicios** | `/webServices` | `ws.php` |
| **Instalación** | `/_instalador` | `instalacion_mysql.php` |
| **Documentación** | `/_documentacion` | `README.md` |

---

### Por Tipo de Contenido

| Tipo | Ubicación | Ejemplos |
|------|-----------|----------|
| **PHP Core** | Raíz, `modulos/` | `index.php`, `sistema.php` |
| **PHP Modelos** | `modulos/*/PHP/modelos/` | `sistema_usuarios_modelo.php` |
| **PHP Controladores** | `modulos/*/PHP/controladores/` | `sistema_sistema_controlador.php` |
| **PHP Vistas** | `modulos/*/PHP/vistas/` | `sistema_dashboard.php` |
| **JavaScript** | `web/vendors/`, `web/js/` | jQuery, Bootstrap, custom.js |
| **CSS** | `web/vendors/`, `web/css/` | Bootstrap, Font Awesome, custom.css |
| **Templates** | `web/templatePHP/` | `form_inicio.php`, `menu_izquierda.php` |
| **Configuración** | `/configuracion/` | `configuracion.php`, `globales.php` |
| **Documentación** | `/_documentacion/` | `README.md`, `01-introduccion.md` |

---

## 🎯 Próximos Pasos

Ahora que conocés la estructura de directorios:

1. 🎨 **[Interfaz Gentella](06-gentella.md)** - Aprendé sobre el template UI
2. 💻 **[Sistema de Módulos](07-modulos.md)** - Creá tus propios módulos
3. 🗄️ **[Base de Datos](11-base-datos.md)** - Esquema y ORM

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 🏗️ Arquitectura | [Ver Arquitectura](04-arquitectura.md) |
| 📦 Instalación | [Ver Instalación](03-instalacion.md) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Arquitectura](04-arquitectura.md) | **Sección siguiente:** [Interfaz Gentella](06-gentella.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
