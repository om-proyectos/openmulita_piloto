# openMulita Piloto

> Framework PHP personalizado con arquitectura MVC y sistema modular

**Fecha de creación:** 10 de setiembre de 2015  
**Versión del documento:** 1.0  
**Estado del proyecto:** Alpha 1.0.1

---

## 📖 ¿Qué es openMulita Piloto?

**openMulita Piloto** es un framework PHP personalizado con arquitectura MVC y sistema modular, diseñado para el desarrollo rápido de aplicaciones web.

### 🏗️ Historia y Evolución

El origen de **openMulita** se remonta a un sistema de gestión CRM desarrollado para implementar múltiples soluciones comerciales. Tras años de desarrollo e implementación en sistemas de mediano y gran porte, se tomó la decisión de transformar ese conocimiento y experiencia en una herramienta más genérica: **un framework escrito en PHP**.

### 🎯 Propósito

Este proyecto nació con el objetivo de:
- ✅ Capitalizar el conocimiento adquirido en desarrollos complejos
- ✅ Ofrecer una base sólida y consistente para nuevos proyectos
- ✅ Mantener la flexibilidad y adaptabilidad multi-propósito
- ✅ Preservar el historial y las configuraciones que lo hicieron exitoso

### ⚠️ Estado Actual

> **Proyecto Histórico:** openMulita Piloto representa el proyecto que impulsó todo nuestro desarrollo. Se mantiene activo por su valor histórico y sentimental, aunque no recibe actualizaciones frecuentes.

**Mantenimiento:**
- ✅ Se realizan ajustes cuando surgen nuevas versiones de PHP o MySQL
- ✅ Se preserva la funcionalidad existente
- ❌ No se desarrollan nuevas características
- ❌ No hay actualizaciones activas de funcionalidades

**Nota:** Este es un proyecto del que estamos **orgullosos**, ya que representa el inicio de todo nuestro ecosistema de desarrollo.

---

## 📋 Información General

| Campo | Valor |
|-------|-------|
| **Nombre del Proyecto** | openMulita Piloto |
| **Tipo** | Sistema modular PHP (framework personalizado) |
| **Interfaz** | Gentella Admin Template (Bootstrap 4) |
| **Versión** | Alpha 1.0.1 |
| **Arquitectura** | MVC personalizado |
| **Base de Datos** | MySQL |
| **Gestor de Dependencias PHP** | Composer |
| **Gestor de Dependencias JS** | Manual (sin package manager) |

---

## 🚀 Instalación

### Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Composer instalado globalmente
- Servidor web (opcional, incluye servidor de desarrollo PHP)

---

### Paso 1: Configuración de Base de Datos

1. Navegue al archivo de configuración del instalador:
   ```
   _instalador/configuracion/configuracion.php
   ```

2. Edite el array `$basesDatos` con sus credenciales de MySQL:

   ```php
   $basesDatos = [
       "MySQL" => [
           "host" => "127.0.0.1",
           "puerto" => "3306",
           "base" => "mulita_piloto",
           "usuario" => "root",
           "clave" => "tu_contraseña",
       ],
   ];
   ```

---

### Paso 2: Ejecutar Script de Instalación

Desde el directorio raíz del proyecto, ejecute el comando de instalación:

```bash
php mulita -i
```

**Comandos alternativos:**
```bash
php mulita instalar
php mulita instalacion
```

El script realizará:
- ✅ Verificación de configuración
- ✅ Creación de la base de datos
- ✅ Importación de tablas y datos iniciales
- ✅ Configuración del sistema

---

### Paso 3: Iniciar el Servidor

Una vez completada la instalación, inicie el servidor de desarrollo:

```bash
php mulita
```

Esto levantará un servidor local en:
```
http://localhost:2015
```

**Nota:** También puede especificar un puerto personalizado:
```bash
php mulita 8080
```

---

### Paso 4: Acceder al Sistema

1. Abra su navegador web
2. Navegue a `http://localhost:2015`
3. Inicie sesión con las credenciales por defecto:

| Campo | Valor |
|-------|-------|
| **Usuario** | `mulitaAdmin` |
| **Contraseña** | `admin` |

---

## 📁 Estructura del Proyecto

```
openMulita_piloto/
├── _instalador/          # Scripts de instalación
├── _documentacion/       # Documentación del proyecto
├── archivos/             # Gestión de archivos
├── configuracion/        # Configuraciones del sistema
├── librerias/            # Librerías personalizadas
├── modulos/              # Módulos del sistema
├── temp/                 # Archivos temporales
├── web/                  # Assets web (CSS, JS, imágenes)
├── webServices/          # Servicios web
├── index.php             # Punto de entrada principal
├── mulita                # Script CLI del sistema
└── README.md             # Este archivo
```

---

## 🛠️ Comandos Disponibles

| Comando | Descripción |
|---------|-------------|
| `php mulita` | Inicia el servidor en puerto 2015 |
| `php mulita [puerto]` | Inicia el servidor en el puerto especificado |
| `php mulita -i` | Ejecuta el script de instalación |
| `php mulita instalar` | Ejecuta el script de instalación |
| `php mulita instalacion` | Ejecuta el script de instalación |

---

## 🔐 Seguridad

> ⚠️ **Importante:** Cambie las credenciales por defecto después de la instalación en un entorno de producción.

---

## 📝 Licencia

Este proyecto está bajo la **Licencia MIT**. Ver el archivo [LICENSE](LICENSE) para más detalles.

### Licencias de Terceros

| Componente | Licencia | Ubicación |
|------------|----------|-----------|
| **Gentella Admin Template** | MIT | `_documentacion/gentella/LICENSE.txt` |
| **Bootstrap 4** | MIT | Incluido en Gentella |
| **jQuery y plugins** | MIT | Incluidos en Gentella |

> **Nota:** Los componentes de terceros mantienen sus licencias originales. Consulte sus respectivos archivos LICENSE para más información.

---

## 👥 Contacto y Soporte

**proyectos@openmulita.com**

---

## 📌 Estado del Desarrollo

- [x] Instalación básica
- [x] Configuración de base de datos
- [x] Sistema de autenticación
- [ ] Documentación de módulos
- [ ] Tests automatizados

---

**Última actualización:** 25 de marzo de 2026
