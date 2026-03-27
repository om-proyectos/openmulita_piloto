# 10 - CLI mulita

> Aprendé a usar la interfaz de línea de comandos de openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Visión General

**mulita** es la herramienta de línea de comandos (CLI - Command Line Interface) de openMulita Piloto. Proporciona una forma rápida y sencilla de ejecutar tareas comunes del sistema desde la terminal.

### ¿Qué es mulita?

`mulita` es un script PHP que se ejecuta desde la terminal y permite:

- ✅ Instalar el sistema automáticamente
- ✅ Iniciar el servidor de desarrollo de PHP
- ✅ Especificar puertos personalizados
- ✅ Ejecutar scripts de mantenimiento (futuro)

### Ubicación

```
/mulita (raíz del proyecto)
```

### Tipo de Herramienta

| Característica | Descripción |
|----------------|-------------|
| **Tipo** | Script PHP CLI |
| **Plataforma** | Multiplataforma (Windows, Linux, macOS) |
| **Requisitos** | PHP CLI instalado |
| **Permisos** | Ejecutable (`chmod +x` en Unix) |

---

## 🚀 Comandos Disponibles

### Resumen de Comandos

| Comando | Descripción | Ejemplo |
|---------|-------------|---------|
| `php mulita` | Iniciar servidor en puerto 2015 | `php mulita` |
| `php mulita [puerto]` | Iniciar servidor en puerto personalizado | `php mulita 8080` |
| `php mulita -i` | Ejecutar instalación | `php mulita -i` |
| `php mulita instalar` | Ejecutar instalación | `php mulita instalar` |
| `php mulita instalacion` | Ejecutar instalación | `php mulita instalacion` |

---

## 📦 Comando 1: Iniciar Servidor de Desarrollo

### Uso Básico

**Comando:** `php mulita`

**Descripción:** Inicia el servidor de desarrollo de PHP en el puerto 2015 por defecto.

**Ejecución:**
```bash
php mulita
```

**Salida esperada:**
```
Corriendo mulita en 2015
PHP 8.0.0 Development Server (http://localhost:2015) started
```

**Acceso:**
- 🌐 URL: `http://localhost:2015`
- 📁 Directorio: Raíz del proyecto

---

### Puerto Personalizado

**Comando:** `php mulita [puerto]`

**Descripción:** Inicia el servidor en el puerto especificado.

**Ejemplos:**

```bash
# Puerto 8080
php mulita 8080

# Puerto 3000
php mulita 3000

# Puerto 8000
php mulita 8000
```

**Salida esperada:**
```
PHP 8.0.0 Development Server (http://localhost:[puerto]) started
```

**Acceso:**
- 🌐 URL: `http://localhost:[puerto]`

---

### Código Fuente

**Archivo:** `/mulita`

```php
<?php

if(isset($argv[1])){
    
    // Verificar si hay argumento
    if($argv[1] == "instalacion" || $argv[1] == "instalar" || $argv[1] == "-i"){
        // Ejecutar instalación
        echo("Estoy Instalalndo");
        include("_instalador/instalacion_mysql.php");
        
    } elseif($argv[1] == ""){
        // Puerto por defecto (2015)
        $salida = shell_exec('php -S localhost:2015');
        
    } else {
        // Puerto personalizado
        $salida = shell_exec('php -S localhost:'.$argv[1]);
    }

} else {
    // Sin argumentos - usar puerto por defecto
    echo("Corriendo mulita en 2015");
    $salida = shell_exec('php -S localhost:2015');
}

?>
```

**Explicación del código:**

| Línea | Propósito |
|-------|-----------|
| `isset($argv[1])` | Verifica si hay argumentos de línea de comandos |
| `$argv[1] == "-i"` | Verifica si es comando de instalación |
| `shell_exec('php -S ...')` | Ejecuta el servidor built-in de PHP |
| `localhost:2015` | Puerto por defecto |
| `localhost:'.$argv[1]` | Puerto personalizado |

---

## 🔧 Comando 2: Instalación del Sistema

### Comandos de Instalación

Hay 3 formas equivalentes de ejecutar la instalación:

```bash
# Opción 1: Usando flag -i
php mulita -i

# Opción 2: Usando palabra 'instalar'
php mulita instalar

# Opción 3: Usando palabra 'instalacion'
php mulita instalacion
```

**Salida esperada:**
```
Estoy Instalalndo
*** Iniciando Instalacion ***

------------------------------------------------
[Script 0001: Creación de tablas]
------------------------------------------------

------------------------------------------------
[Script 0002: Creación de triggers]
------------------------------------------------

------------------------------------------------
[Script 0003: Creación de funciones]
------------------------------------------------

------------------------------------------------
[Script 0004: Configuraciones iniciales]
------------------------------------------------

------------------------------------------------
[Script 1000: Integración]
------------------------------------------------

 0 horas, 0 minutos, 15 segundos
```

---

### Proceso de Instalación

**Archivo principal:** `/_instalador/instalacion_mysql.php`

**Flujo de instalación:**

```
1. mulita recibe argumento "-i", "instalar" o "instalacion"
   ↓
2. Incluye _instalador/instalacion_mysql.php
   ↓
3. instalacion_mysql.php:
   - Carga funciones MySQL desde librerias/funciones_mysql.php
   - Carga configuración desde configuracion/configuracion.php
   - Escanea directorio _instalador/scripts/
   - Ordena scripts alfabéticamente
   - Ejecuta cada script en orden
   ↓
4. Scripts se ejecutan en orden:
   - 0001: Crear tablas
   - 0002: Crear triggers
   - 0003: Crear funciones almacenadas
   - 0004: Insertar datos iniciales
   - 1000: Integraciones
   ↓
5. Muestra tiempo total de instalación
```

---

### Scripts de Instalación

**Directorio:** `/_instalador/scripts/`

| Script | Propósito |
|--------|-----------|
| `0001_sistema_instalacion_tablas_mysql.php` | Crear todas las tablas de la BD |
| `0002_sistema_instalacion_triggers_mysql.php` | Crear triggers de la BD |
| `0003_sistema_instalacion_funciones_mysql.php` | Crear funciones almacenadas |
| `0004_sistema_instalacion_configuraciones_mysql.php` | Insertar datos iniciales |
| `1000_Integracion_instalacion_configuraciones_mysql.php` | Configuraciones de integración |

---

### Script 0004: Datos Iniciales

**Propósito:** Insertar configuraciones básicas y usuarios por defecto.

**Datos insertados:**

#### 1. Códigos de Respuesta

```sql
INSERT INTO sistema_codigos_respuestas VALUES
(1000,'Transaccion Exitosa','exitosa','...','positivo'),
(1001,'Transaccion Fallida','falliida','...','negativo'),
(1002,'Falta Permiso','permisos','...','negativo'),
(1003,'Registro Duplicado','duplicado','...','negativo'),
(1004,'Clave Incorrecta','clave','...','negativo'),
-- ... más códigos
```

#### 2. Estados del Sistema

```sql
INSERT INTO sistema_estados VALUES
(1,'Ingresado','Es estado que recién se ingresa el registro'),
(2,'Activado','Es el estado que el registro esta en funcionamiento'),
(3,'Desactivado','Es el estado que el registro esta momentáneamente fuera de servicio'),
(4,'Borrado','Es el estado que no esta accesible'),
(5,'Reactivado','Es el estado que se vuelve a poner en funcionamiento'),
(6,'Cancelado','Es el estado que se corta un proceso'),
-- ... más estados (24 en total)
```

#### 3. Tipos de Edición

```sql
INSERT INTO sistema_tipo_edicion VALUES
(1,'Alta','Es cuando se realiza el ingreso de un registro'),
(2,'Actualizacion de Datos','Es cuando se realiza una modificación en los datos'),
(3,'Cambio Estado','Es cuando un registro solo cambia de estado'),
(4,'Cambio Clave','Es es cuando el usuario cambia la clave a través de el perfil'),
(5,'Automatica','Es cuando se realiza a través de un proceso automatizado'),
(6,'Reseteo Clave','Es cuando el administrador le asigna una clave predetermina');
```

#### 4. Usuarios por Defecto

```sql
INSERT INTO sistema_usuarios VALUES
(1,'mulitaAdmin','mulAdmin@mulita.com','[clave_encriptada]','avatar5','Es el Usuario Principal',2,...,'administrador'),
(2,'mulitaDesa','damisintesis109@gmail.com','[clave_encriptada]','avatar5','Es el Usuario Desarrolador',2,...,'desarrollador'),
(3,'mulitaExterno','usuarioExterno@uruerp.com','[clave_encriptada]','avatar1','Es el Usuario usado en caso que la transaccion haya sido de afuera',2,...,'estandar'),
(4,'admin','admin@mulita.com','[clave_encriptada]','avatar5','Usuario Inicial',2,...,'administrador');
```

**Credenciales por defecto:**

| Usuario | Contraseña | Rol | Email |
|---------|------------|-----|-------|
| `mulitaAdmin` | `admin` | administrador | mulAdmin@mulita.com |
| `mulitaDesa` | `admin` | desarrollador | damisintesis109@gmail.com |
| `mulitaExterno` | `admin` | estandar | usuarioExterno@uruerp.com |
| `admin` | `admin` | administrador | admin@mulita.com |

> ⚠️ **IMPORTANTE:** Cambiar las contraseñas inmediatamente después de la instalación.

#### 5. Módulo Sistema

```sql
INSERT INTO sistema_modulos VALUES
('Sistema','sistema','Es el modulo principal del sistema',2,...);
```

#### 6. Gestiones y Acciones

```sql
-- Gestión Sistema
INSERT INTO sistema_gestiones VALUES
('Sistema',@idModulo,'sistema','Es la gestión que gestiona lo mas general...',2,...);

-- Acciones de Sistema
INSERT INTO sistema_acciones VALUES
('Listar Módulos',@idModulo,@idGestion,'modulosListar','...',2,...),
('Ficha del Módulos',@idModulo,@idGestion,'moduloFicha','...',2,...),
('Activar Módulos',@idModulo,@idGestion,'moduloActivar','...',2,...),
-- ... más acciones

-- Gestión Usuarios
INSERT INTO sistema_gestiones VALUES
('Usuario',@idModulo,'usuarios','Es la gestión que controla los usuarios...',2,...);

-- Acciones de Usuarios
INSERT INTO sistema_acciones VALUES
('Listado Usuarios',@idModulo,@idGestion,'usuariosListar','...',2,...),
('Ficha Usuario',@idModulo,@idGestion,'usuarioFicha','...',2,...),
('Ingresar Usuarios',@idModulo,@idGestion,'usuariosIngresar','...',2,...),
-- ... más acciones
```

---

### Código de instalacion_mysql.php

**Archivo:** `/_instalador/instalacion_mysql.php`

```php
<?php
// Cargar funciones MySQL
if(file_exists('_instalador/librerias/funciones_mysql.php')){
    require_once('_instalador/librerias/funciones_mysql.php');
} else {
    require_once('librerias/funciones_mysql.php');
}

// Cargar configuración
if(file_exists('_instalador/configuracion/configuracion.php')){
    require_once('_instalador/configuracion/configuracion.php');
} else {
    require_once('configuracion/configuracion.php');
}

// Directorio de scripts
$ruta = "_instalador/scripts/";
if(file_exists($ruta)){
    // Usar directorio encontrado
} else {
    $ruta = "scripts/";
}

// Aumentar tiempo de ejecución
ini_set('max_execution_time', 500);

$horaInicio = date("Y-m-d h:i:s");
echo("*** Iniciando Instalacion ***");

// Escanear directorio de scripts
$gestor = opendir($ruta);
$arrayArchivos = array();

while(($archivo = readdir($gestor)) !== false) {
    $arrayArchivos[] = $archivo;
}
closedir($gestor);

// Ordenar archivos alfabéticamente
sort($arrayArchivos);

// Ejecutar cada script
foreach($arrayArchivos as $archivo) {
    $ruta_completa = $ruta . "/" . $archivo;
    
    if($archivo != "." && $archivo != "..") {
        if(file_exists($ruta_completa)) {
            try {
                echo("\n<br>------------------------------------------------<br>\n");
                include($ruta_completa);
                echo("\n<br>------------------------------------------------<br>\n");
            } catch (Exception $e) {
                echo 'Excepción capturada: ', $e->getMessage(), "\n";
            }
        }
    }
}

$horaFin = date("Y-m-d h:i:s");
$fecha1 = new DateTime($horaInicio);
$fecha2 = new DateTime($horaFin);
$diferencia = $fecha1->diff($fecha2);

printf("\n %d horas, %d minutos, %d segundos", 
       $diferencia->h, $diferencia->i, $diferencia->s);
?>
```

---

## 🛠️ Configuración Previa a la Instalación

### Paso 1: Configurar Base de Datos

**Archivo:** `/_instalador/configuracion/configuracion.php`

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
        "host" => "127.0.0.1",      // ← Configurar host
        "puerto" => "3306",         // ← Configurar puerto
        "base" => "mulita_piloto_basica",  // ← Configurar nombre BD
        "usuario" => "root",        // ← Configurar usuario
        "clave" => "ServBay.dev",   // ← Configurar contraseña
    ],
];
?>
```

**Parámetros a configurar:**

| Parámetro | Descripción | Ejemplo |
|-----------|-------------|---------|
| `host` | Servidor MySQL | `127.0.0.1`, `localhost` |
| `puerto` | Puerto MySQL | `3306` (default) |
| `base` | Nombre de la BD | `mulita_piloto_basica` |
| `usuario` | Usuario MySQL | `root` |
| `clave` | Contraseña | `tu_contraseña` |

---

### Paso 2: Verificar Permisos

**En sistemas Unix (Linux/macOS):**

```bash
# Dar permisos de ejecución al script mulita
chmod +x mulita

# Verificar permisos
ls -l mulita

# Salida esperada:
# -rwxr-xr-x 1 usuario grupo XXX mulita
```

**En Windows:**

No se requieren permisos especiales, solo ejecutar con PHP CLI.

---

## 📝 Ejemplos de Uso

### Ejemplo 1: Instalación Completa

```bash
# 1. Navegar al directorio del proyecto
cd /path/to/openmulita_piloto

# 2. Configurar base de datos en _instalador/configuracion/configuracion.php
# (Editar con tu editor favorito)
nano _instalador/configuracion/configuracion.php

# 3. Ejecutar instalación
php mulita -i

# 4. Esperar a que complete
# *** Iniciando Instalacion ***
# ...
#  0 horas, 0 minutos, 15 segundos

# 5. Iniciar servidor
php mulita

# 6. Abrir navegador en http://localhost:2015
# 7. Loguearse con mulitaAdmin / admin
```

---

### Ejemplo 2: Servidor en Puerto Alternativo

```bash
# El puerto 2015 está ocupado, usar 8080
php mulita 8080

# Salida:
# PHP 8.0.0 Development Server (http://localhost:8080) started

# Abrir http://localhost:8080 en el navegador
```

---

### Ejemplo 3: Múltiples Instancias

```bash
# Terminal 1: Puerto 2015
php mulita 2015

# Terminal 2: Puerto 2016
php mulita 2016

# Terminal 3: Puerto 8000
php mulita 8000

# Ahora tenés 3 instancias corriendo en paralelo
```

---

## ⚠️ Limitaciones Conocidas

### Comparación con Otras Herramientas CLI

| Característica | mulita | Laravel Artisan | Symfony Console |
|----------------|--------|-----------------|-----------------|
| **Instalación** | ✅ Sí | ✅ Sí | ✅ Sí |
| **Servidor Dev** | ✅ Sí | ✅ Sí | ✅ Sí |
| **Generar CRUD** | ❌ No | ❌ No (requiere paquetes) | ✅ Sí |
| **Migraciones** | ❌ No | ✅ Sí | ✅ Sí (Doctrine) |
| **Tests** | ❌ No | ✅ Sí | ✅ Sí |
| **Cache** | ❌ No | ✅ Sí | ✅ Sí |
| **Queue** | ❌ No | ✅ Sí | ✅ Sí |
| **Comandos Custom** | ❌ No | ✅ Sí | ✅ Sí |

**Estado actual:**
- ✅ Funcionalidad básica operativa
- ⚠️ No comparable con herramientas modernas (Artisan, Symfony Console)
- 💡 Área de mejora futura

---

### Áreas de Mejora Futura

| Funcalidad | Descripción | Prioridad |
|------------|-------------|-----------|
| **Generar módulos** | `php mulita make:modulo Productos` | Alta |
| **Generar modelos** | `php mulita make:modelo Producto` | Alta |
| **Generar controladores** | `php mulita make:controlador Productos` | Alta |
| **Migraciones** | `php mulita migrate:run` | Media |
| **Limpieza de caché** | `php mulita cache:clear` | Media |
| **Backup de BD** | `php mulita db:backup` | Baja |
| **Comandos personalizados** | Crear comandos custom | Baja |

---

## 🔒 Consideraciones de Seguridad

### En Producción

| Consideración | Descripción |
|---------------|-------------|
| ⚠️ **No usar servidor built-in** | Usar Apache/Nginx en producción |
| ⚠️ **Restringir acceso** | No exponer `mulita` públicamente |
| ⚠️ **Cambiar credenciales** | Cambiar contraseñas por defecto inmediatamente |
| ⚠️ **Eliminar instalador** | Borrar o proteger `/_instalador/` después de instalar |

### Después de la Instalación

```bash
# Opción 1: Eliminar directorio de instalación
rm -rf _instalador/

# Opción 2: Renombrar para deshabilitar
mv _instalador _instalador.backup

# Opción 3: Restringir permisos
chmod 000 _instalador/
```

---

## 🐛 Solución de Problemas

### Problema 1: "Permission denied"

**Error:**
```bash
bash: ./mulita: Permission denied
```

**Solución:**
```bash
# Dar permisos de ejecución
chmod +x mulita

# O ejecutar con PHP directamente
php mulita
```

---

### Problema 2: "Port already in use"

**Error:**
```
PHP 8.0.0 Development Server failed to start on port 2015
```

**Solución:**
```bash
# Usar otro puerto
php mulita 8080

# O encontrar qué proceso usa el puerto
lsof -i :2015  # Linux/macOS
netstat -ano | findstr :2015  # Windows
```

---

### Problema 3: "PHP CLI not found"

**Error:**
```bash
bash: php: command not found
```

**Solución:**
```bash
# Verificar instalación de PHP
php -v

# Si no está instalado:
# Ubuntu/Debian:
sudo apt-get install php-cli

# macOS (con Homebrew):
brew install php

# Windows:
# Agregar PHP al PATH del sistema
```

---

### Problema 4: Error en Instalación MySQL

**Error:**
```
Excepción capturada: SQLSTATE[HY000] [2002] Connection refused
```

**Solución:**
```bash
# 1. Verificar que MySQL esté corriendo
mysqladmin -u root -p status

# 2. Verificar configuración en _instalador/configuracion/configuracion.php
# - Host correcto
# - Puerto correcto
# - Usuario y contraseña válidos

# 3. Verificar que la extensión PDO esté habilitada
php -m | grep pdo
```

---

### Problema 5: "max_execution_time exceeded"

**Error:**
```
Fatal error: Maximum execution time of 30 seconds exceeded
```

**Solución:**

El script ya incluye `ini_set('max_execution_time', 500);`, pero si persiste:

```bash
# Aumentar tiempo en php.ini
# Editar php.ini y buscar:
max_execution_time = 500

# O ejecutar con configuración temporal
php -d max_execution_time=500 mulita -i
```

---

## 🎯 Próximos Pasos

Ahora que conocés la CLI mulita:

1. 🗄️ **[Base de Datos](11-base-datos.md)** - Esquema y ORM
2. 🔒 **[Seguridad](12-seguridad.md)** - Buenas prácticas avanzadas
3. 🛠️ **[Desarrollo y Extensión](13-desarrollo.md)** - Añadir funcionalidades

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| 📦 Instalación | [Ver Instalación](03-instalacion.md) |
| 🗄️ Base de Datos | [Ver Base de Datos](11-base-datos.md) |
| 🐘 PHP CLI | [Documentación oficial](https://www.php.net/manual/en/features.commandline.php) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Usuarios y Permisos](09-usuarios.md) | **Sección siguiente:** [Base de Datos](11-base-datos.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
