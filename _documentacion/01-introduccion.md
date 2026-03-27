# 01 - Introducción a openMulita Piloto

> Conocé el origen, propósito y características del framework

**Versión del documento:** 1.0  
**Última actualización:** 25 de marzo de 2026

---

## 📖 ¿Qué es openMulita Piloto?

**openMulita Piloto** es un framework PHP personalizado con arquitectura MVC (Modelo-Vista-Controlador) y sistema modular, diseñado para el desarrollo rápido de aplicaciones web empresariales.

### Definición Técnica

Es un **framework PHP ligero** que proporciona:
- 🏗️ Una arquitectura MVC personalizada
- 🧩 Un sistema de módulos independiente
- 🎨 Integración con Gentella Admin Template (Bootstrap 4)
- 🗄️ Conexión y gestión de bases de datos MySQL
- 🔐 Sistema de autenticación y permisos
- 🛠️ Herramientas CLI básicas

---

## 🏗️ Historia y Evolución

### El Origen: Un Sistema CRM

El origen de **openMulita** se remonta a un sistema de gestión CRM (Customer Relationship Management) desarrollado para implementar múltiples soluciones comerciales.

Durante años, este sistema fue evolucionando e implementándose en proyectos de **mediano y gran porte**, adquiriendo:
- ✅ Consistencia en el historial de desarrollo
- ✅ Configuraciones multi-propósito adaptables
- ✅ Funcionalidades empresariales robustas
- ✅ Conocimiento acumulado en cada iteración

### La Transformación: De CRM a Framework

Tras la experiencia adquirida, se tomó la decisión de **transformar ese conocimiento en una herramienta más genérica**: un framework escrito en PHP que pudiera:

1. 🎯 Capitalizar el conocimiento adquirido
2. 🏗️ Ofrecer una base sólida para nuevos proyectos
3. 🔄 Mantener la flexibilidad y adaptabilidad
4. 📦 Preservar el historial y configuraciones exitosas

### El Resultado: openMulita Piloto

Nació así **openMulita Piloto**, la versión piloto que representa:
- 🚀 El inicio de un ecosistema de proyectos
- 📚 La base para futuros desarrollos
- 🏆 Un proyecto del que estamos orgullosos

---

## 🎯 Objetivos del Sistema

### Objetivo Principal

> Proporcionar una base sólida y flexible para el desarrollo rápido de aplicaciones web, aprovechando el conocimiento acumulado en desarrollos complejos.

### Objetivos Específicos

| Objetivo | Descripción |
|----------|-------------|
| 🏗️ **Arquitectura sólida** | Ofrecer una estructura MVC clara y mantenible |
| 🧩 **Modularidad** | Permitir la creación de funcionalidades independientes |
| 🔄 **Flexibilidad** | Adaptarse a múltiples tipos de proyectos |
| 📦 **Rapidez** | Acelerar el desarrollo de nuevas aplicaciones |
| 🔐 **Seguridad** | Implementar buenas prácticas de seguridad |
| 📚 **Documentación** | Proveer guías claras para desarrolladores |

---

## ⭐ Características Principales

### 🏗️ Arquitectura

- ✅ **MVC Personalizado** - Patrón Modelo-Vista-Controlador adaptado
- ✅ **Sistema Modular** - Organización por módulos independientes
- ✅ **Enrutamiento flexible** - Basado en módulos, gestiones y acciones
- ✅ **Separación de capas** - Lógica, vista y datos claramente diferenciadas

### 🎨 Interfaz de Usuario

- ✅ **Gentella Admin Template** - Template Bootstrap 4 profesional
- ✅ **Componentes UI** - Formularios, tablas, gráficos, calendarios
- ✅ **Responsive Design** - Adaptable a dispositivos móviles
- ✅ **Iconos Font Awesome** - Amplia biblioteca de iconos

### 🗄️ Base de Datos

- ✅ **MySQL** - Motor de base de datos relacional
- ✅ **ORM Personalizado** - Patrón de acceso a datos propio
- ✅ **Consultas preparadas** - Prevención de SQL injection
- ✅ **Transacciones** - Soporte para operaciones atómicas

### 🔐 Seguridad

- ✅ **Autenticación** - Sistema de login/logout
- ✅ **Permisos por niveles** - Sistema de "poder" de usuario
- ✅ **Sesiones seguras** - Gestión de sesiones PHP
- ✅ **Validación de datos** - Sanitización de formularios
- ✅ **Encriptación** - Contraseñas cifradas

### 🛠️ Herramientas

- ✅ **CLI `mulita`** - Comandos de línea de comandos
- ✅ **Servidor de desarrollo** - PHP built-in server
- ✅ **Script de instalación** - Automatización de setup
- ✅ **Web Services** - Endpoints AJAX y REST

### 📦 Dependencias

| Tipo | Gestor | Estado |
|------|--------|--------|
| PHP | Composer | ✅ Configurado |
| JavaScript | Manual (vendors) | ⚠️ Sin package manager |

---

## 📋 Requisitos del Sistema

### Requisitos Mínimos

| Componente | Versión Mínima | Recomendada |
|------------|----------------|-------------|
| **PHP** | 7.4 | 8.0+ |
| **MySQL** | 5.7 | 8.0+ |
| **Apache/Nginx** | Cualquier versión reciente | Última estable |
| **Navegador** | Chrome 80+, Firefox 75+ | Última versión |

### Extensiones PHP Requeridas

```
✅ PDO (PHP Data Objects)
✅ PDO_MySQL
✅ Session
✅ JSON
✅ OpenSSL (para encriptación)
✅ Mbstring (para manejo de strings)
```

### Requisitos de Servidor

| Recurso | Mínimo | Recomendado |
|---------|--------|-------------|
| **RAM** | 512 MB | 2 GB+ |
| **Almacenamiento** | 100 MB | 1 GB+ |
| **CPU** | 1 núcleo | 2+ núcleos |

### Herramientas de Desarrollo

```bash
✅ PHP CLI (Command Line Interface)
✅ Composer (gestor de dependencias PHP)
✅ Git (control de versiones)
✅ Navegador web moderno
```

---

## 📁 Estructura del Proyecto (Resumen)

```
openMulita_piloto/
├── _instalador/          # Scripts de instalación
├── _documentacion/       # Documentación del proyecto
├── archivos/             # Gestión de archivos subidos
├── configuracion/        # Configuraciones del sistema
├── librerias/            # Dependencias PHP (Composer)
├── modulos/              # Módulos del sistema (CORE)
├── temp/                 # Archivos temporales
├── web/                  # Assets web (CSS, JS, imágenes)
├── webServices/          # Servicios web
├── index.php             # Punto de entrada principal
├── mulita                # Script CLI del sistema
├── sistema.php           # Controlador principal
└── README.md             # Documentación principal
```

### Directorios Principales

| Directorio | Propósito |
|------------|-----------|
| `/modulos` | Core del sistema - controladores, modelos, vistas |
| `/web` | Capa visual - templates, CSS, JavaScript |
| `/configuracion` | Archivos de configuración del sistema |
| `/librerias` | Dependencias PHP gestionadas con Composer |
| `/_instalador` | Scripts de instalación y configuración inicial |

---

## 🚀 ¿Qué podés hacer con openMulita Piloto?

### ✅ Casos de Uso Ideales

| Tipo de Proyecto | Descripción |
|------------------|-------------|
| 🏢 **Sistemas Empresariales** | ERPs, CRMs, sistemas de gestión interna |
| 📊 **Dashboards Administrativos** | Paneles de control, reportes, métricas |
| 🛒 **E-commerce** | Tiendas online, catálogos de productos |
| 📝 **Sistemas de Contenido** | CMS, blogs, portales informativos |
| 🎓 **Plataformas Educativas** | LMS, sistemas de cursos, evaluaciones |
| 🏥 **Sistemas de Salud** | Gestión de pacientes, turnos, historias clínicas |
| 📦 **Sistemas de Inventario** | Control de stock, almacenes, logística |

### ✅ Ventajas para Desarrolladores

- 🚀 **Desarrollo rápido** - Estructura lista para usar
- 🧩 **Extensible** - Fácil de añadir nuevas funcionalidades
- 📚 **Documentado** - Guías claras para cada componente
- 🔧 **Flexible** - Adaptable a diferentes necesidades
- 💡 **Basado en convenciones** - Código predecible y mantenible

---

## ⚠️ Consideraciones Importantes

### Estado del Proyecto

> **Proyecto Histórico:** openMulita Piloto es un proyecto de valor histórico que representa el inicio del ecosistema openMulita.

| Aspecto | Estado |
|---------|--------|
| **Mantenimiento** | ✅ Activo (compatibilidad PHP/MySQL) |
| **Nuevas características** | ❌ No se desarrollan |
| **Actualizaciones** | ❌ No hay actualizaciones activas |
| **Soporte** | ✅ Básico / Comunidad |

### Cuándo Usar openMulita Piloto

| ✅ Sí Usar | ⚠️ Considerar Alternativas |
|-----------|---------------------------|
| Proyectos internos / empresariales | Proyectos que requieren actualizaciones frecuentes |
| Prototipos rápidos | Sistemas que necesitan comunidad activa |
| Aprendizaje de arquitectura MVC | Proyectos que requieren soporte comercial |
| Sistemas con requisitos específicos | Aplicaciones que necesitan features modernas |

---

## 📚 Próximos Pasos

Ahora que conocés openMulita Piloto, te recomendamos continuar con:

1. 📄 **[Licencias](02-licencias.md)** - Conocé las licencias y atribuciones
2. 📦 **[Instalación](03-instalacion.md)** - Instalá el sistema en tu entorno
3. 🏗️ **[Arquitectura](04-arquitectura.md)** - Entendé cómo funciona internamente

---

## 🔗 Recursos Relacionados

| Recurso | Enlace |
|---------|--------|
| 📖 README Principal | [Ver README.md](../README.md) |
| 📋 Plan de Documentación | [Ver planDocumentacion.md](planDocumentacion.md) |
| 🎨 Gentella Template | [Ver documentación](gentella/README.md) |
| 🌐 Sitio Web | `openmulita.com` |
| 📧 Contacto | `proyectos@openmulita.com` |

---

**Sección anterior:** [Índice](README.md) | **Sección siguiente:** [Licencias](02-licencias.md)

---

*openMulita Piloto - Framework PHP con arquitectura MVC y sistema modular*
