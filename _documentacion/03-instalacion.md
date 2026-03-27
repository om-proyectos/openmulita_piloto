# 03 - Instalación y Configuración

> Guía paso a paso para instalar y configurar openMulita Piloto

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📋 Requisitos Previos

Antes de comenzar, asegurate de tener instalado:

### Software Requerido

| Componente | Versión Mínima | Versión Recomendada |
|------------|----------------|---------------------|
| **PHP** | 7.4 | 8.0+ |
| **MySQL** | 5.7 | 8.0+ |
| **Composer** | 2.0+ | Última estable |
| **Git** | Cualquier versión | Última estable |

### Extensiones PHP Necesarias

Verificá que tu PHP tenga habilitadas las siguientes extensiones:

```bash
✅ PDO
✅ PDO_MySQL
✅ Session
✅ JSON
✅ OpenSSL
✅ Mbstring
```

**Para verificar:**
```bash
php -m | grep -E "pdo|session|json|openssl|mbstring"
```

### Herramientas Recomendadas

```bash
✅ PHP CLI (Command Line Interface)
✅ Editor de código (VS Code, PhpStorm, etc.)
✅ Cliente MySQL (phpMyAdmin, MySQL Workbench, DBeaver)
✅ Navegador web moderno (Chrome, Firefox, Edge)
```

---

## 📦 Paso 1: Obtener el Proyecto

### Opción A: Clonar desde Repositorio (Recomendado)

```bash
# Clonar el repositorio
git clone <URL_DEL_REPOSITORIO> openmulita_piloto

# Ingresar al directorio
cd openmulita_piloto
```

### Opción B: Descargar Archivo ZIP

1. Descargá el archivo ZIP del proyecto
2. Extraelo en tu directorio de trabajo
3. Abrí una terminal en la carpeta extraída

### Opción C: Copia Local

Si ya tenés el proyecto en tu sistema:

```bash
# Navegar al directorio del proyecto
cd /ruta/a/openmulita_piloto
```

---

## ⚙️ Paso 2: Configuración de Base de Datos

### 2.1 Acceder al Archivo de Configuración

Navegá al archivo de configuración del instalador:

```
_instalador/configuracion/configuracion.php
```

### 2.2 Editar Configuración de MySQL

Abrí el archivo y modificá el array `$basesDatos` con tus credenciales:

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
        "host" => "127.0.0.1",      // Host de tu base de datos
        "puerto" => "3306",         // Puerto MySQL (default: 3306)
        "base" => "mulita_piloto_basica",  // Nombre de la base de datos
        "usuario" => "root",        // Usuario de MySQL
        "clave" => "tu_contraseña", // Contraseña del usuario
    ],
];
```

### 2.3 Parámetros de Configuración

| Parámetro | Descripción | Ejemplo |
|-----------|-------------|---------|
| `host` | Dirección del servidor MySQL | `127.0.0.1`, `localhost` |
| `puerto` | Puerto de conexión MySQL | `3306` (default) |
| `base` | Nombre de la base de datos | `mulita_piloto_basica` |
| `usuario` | Usuario de MySQL | `root` |
| `clave` | Contraseña del usuario | `tu_contraseña` |

### 2.4 Crear Base de Datos (Opcional)

El script de instalación puede crear la base de datos automáticamente, pero si preferís crearla manualmente:

```sql
CREATE DATABASE mulita_piloto_basica 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

**Con privilegios:**
```sql
GRANT ALL PRIVILEGES ON mulita_piloto_basica.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
```

---

## 🚀 Paso 3: Ejecutar Script de Instalación

### 3.1 Abrir Terminal

Navegá al directorio raíz del proyecto:

```bash
cd /ruta/a/openmulita_piloto
```

### 3.2 Ejecutar Instalación

El proyecto incluye un script de instalación automatizado. Para ejecutarlo:

```bash
php mulita -i
```

**Comandos alternativos:**
```bash
php mulita instalar
php mulita instalacion
```

### 3.3 Proceso de Instalación

El script realizará automáticamente:

```
┌─────────────────────────────────────────┐
│  Instalación de openMulita Piloto       │
├─────────────────────────────────────────┤
│  ✅ Verificación de configuración       │
│  ✅ Conexión a base de datos            │
│  ✅ Creación de tablas                  │
│  ✅ Importación de datos iniciales      │
│  ✅ Configuración del sistema           │
│  ✅ Validación de instalación           │
└─────────────────────────────────────────┘
```

### 3.4 Salida Esperada

Deberías ver un mensaje similar a:

```
Estoy Instalalndo
┌─────────────────────────────────────────┐
│  ✓ Conexión a MySQL exitosa            │
│  ✓ Base de datos creada                │
│  ✓ Tablas instaladas                   │
│  ✓ Datos iniciales cargados            │
│  ✓ Configuración completada            │
└─────────────────────────────────────────┘
¡Instalación completada con éxito!
```

---

## 🔍 Paso 4: Verificar Instalación

### 4.1 Verificar Archivos de Configuración

Controlá que se hayan creado los archivos necesarios:

```bash
# Verificar estructura
ls -la configuracion/
ls -la _instalador/
```

### 4.2 Verificar Base de Datos

Conectate a tu MySQL y verificá las tablas:

```bash
mysql -u root -p
```

```sql
USE mulita_piloto_basica;
SHOW TABLES;
```

**Tablas esperadas:**
```
+----------------------------------+
| Tables_in_mulita_piloto_basica   |
+----------------------------------+
| sistema_usuarios                 |
| sistema_usuarios_transacciones   |
| sistema_permisos                 |
| ... (otras tablas del sistema)   |
+----------------------------------+
```

---

## 🌐 Paso 5: Iniciar el Servidor

### 5.1 Iniciar Servidor de Desarrollo

openMulita incluye un servidor de desarrollo basado en PHP built-in server.

**Desde el directorio raíz:**

```bash
php mulita
```

Esto iniciará el servidor en:
```
http://localhost:2015
```

### 5.2 Puerto Personalizado

Si el puerto 2015 está ocupado, especificá otro puerto:

```bash
php mulita 8080
```

**Comando genérico:**
```bash
php mulita [puerto]
```

### 5.3 Salida del Servidor

Deberías ver:

```
Corriendo mulita en 2015
PHP 8.0.0 Development Server (http://localhost:2015) started
```

### 5.4 Detener el Servidor

Para detener el servidor, presioná:
```
Ctrl + C
```

---

## 🌍 Paso 6: Acceder a la Aplicación

### 6.1 Abrir en el Navegador

1. Abrí tu navegador web favorito
2. Navegá a: `http://localhost:2015` (o el puerto que configuraste)

### 6.2 Primer Inicio de Sesión

Utilizá las credenciales por defecto:

| Campo | Valor |
|-------|-------|
| **Usuario** | `mulitaAdmin` |
| **Contraseña** | `admin` |

### 6.3 Interfaz Principal

Deberías ver la interfaz de Gentella con:
- ✅ Menú lateral izquierdo
- ✅ Barra de navegación superior
- ✅ Panel de control principal
- ✅ Opciones de usuario

---

## 🔐 Paso 7: Seguridad Post-Instalación

### ⚠️ IMPORTANTE: Cambiar Credenciales por Defecto

**Por seguridad, cambiá la contraseña del usuario administrador inmediatamente:**

1. Iniciá sesión con `mulitaAdmin` / `admin`
2. Navegá a **Perfil** o **Configuración de Usuario**
3. Cambiá la contraseña
4. Guardá los cambios

### 7.2 Configurar Entorno de Producción

Si estás instalando en producción:

| Acción | Descripción |
|--------|-------------|
| 🔒 **Cambiar credenciales** | Modificá todas las contraseñas por defecto |
| 🔒 **Configurar HTTPS** | Usá SSL/TLS para conexiones seguras |
| 🔒 **Restringir acceso** | Configurá reglas de firewall |
| 🔒 **Ocultar errores PHP** | Desactivá `display_errors` en producción |
| 🔒 **Backup de BD** | Configurá backups automáticos |

### 7.3 Archivos Sensibles

Protegé los siguientes archivos en producción:

```
✅ configuracion/configuracion.php
✅ configuracion/globales.php
✅ _instalador/ (todo el directorio)
✅ archivos/ (acceso restringido)
```

---

## 🛠️ Solución de Problemas Comunes

### Error: "No se puede conectar a MySQL"

**Causas posibles:**
- ❌ Credenciales incorrectas
- ❌ Servidor MySQL no está corriendo
- ❌ Puerto incorrecto
- ❌ Base de datos no existe

**Solución:**
```bash
# Verificar que MySQL esté corriendo
mysqladmin -u root -p status

# Verificar credenciales en configuracion.php
# Asegurarse que la base de datos existe
```

---

### Error: "Permission denied" al ejecutar `mulita`

**Causa:** El archivo no tiene permisos de ejecución

**Solución:**
```bash
chmod +x mulita
php mulita -i
```

---

### Error: "Port already in use"

**Causa:** El puerto 2015 (o el especificado) está en uso

**Solución:**
```bash
# Usar otro puerto
php mulita 8080

# O encontrar qué usa el puerto
lsof -i :2015
```

---

### Error: "Extension PDO not found"

**Causa:** La extensión PDO no está habilitada en PHP

**Solución:**
```bash
# En php.ini, descomentar:
extension=pdo
extension=pdo_mysql

# Reiniciar el servidor web
```

---

### Error: "Composer not found"

**Causa:** Composer no está instalado o no está en el PATH

**Solución:**
```bash
# Instalar Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Verificar instalación
composer --version
```

---

## 📋 Checklist de Instalación

Marcar cada paso completado:

- [ ] ✅ PHP 7.4+ instalado
- [ ] ✅ MySQL 5.7+ instalado
- [ ] ✅ Composer instalado
- [ ] ✅ Proyecto descargado/clonado
- [ ] ✅ Archivo `configuracion.php` editado
- [ ] ✅ Base de datos creada (opcional)
- [ ] ✅ Script de instalación ejecutado (`php mulita -i`)
- [ ] ✅ Servidor iniciado (`php mulita`)
- [ ] ✅ Acceso vía navegador verificado
- [ ] ✅ Login con credenciales por defecto
- [ ] ✅ Contraseña cambiada (seguridad)

---

## 📊 Estructura Resultante

Después de la instalación, tu proyecto debería verse así:

```
openMulita_piloto/
├── _instalador/
│   ├── configuracion/
│   │   └── configuracion.php    ← Configurado
│   └── instalacion_mysql.php    ← Ejecutado
├── configuracion/
│   ├── configuracion.php        ← Auto-generado
│   └── globales.php             ← Auto-generado
├── modulos/
│   ├── sistema/                 ← Módulo core
│   └── perfil/                  ← Módulo perfil
├── web/
│   ├── templatePHP/             ← Plantillas
│   ├── vendors/                 ← Librerías JS
│   └── css/                     ← Estilos personalizados
├── archivos/                    ← Para uploads
├── temp/                        ← Temporales
├── librerias/
│   └── composer.json            ← Dependencias
├── mulita                       ← CLI
└── index.php                    ← Entry point
```

---

## 🎯 Próximos Pasos

Ahora que tenés el sistema instalado:

1. 🏗️ **[Arquitectura](04-arquitectura.md)** - Entendé cómo funciona internamente
2. 📁 **[Estructura de Directorios](05-estructura.md)** - Conocé la organización del proyecto
3. 💻 **[Sistema de Módulos](07-modulos.md)** - Aprendé a crear módulos

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 Documentación Principal | [Ver README.md](../README.md) |
| ⚙️ Configuración | `configuracion/configuracion.php` |
| 🛠️ CLI mulita | [Ver sección CLI](10-cli.md) |
| 🗄️ Base de Datos | [Ver sección BD](11-base-datos.md) |
| 📧 Soporte | `proyectos@openmulita.com` |

---

**Sección anterior:** [Licencias](02-licencias.md) | **Sección siguiente:** [Arquitectura](04-arquitectura.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
