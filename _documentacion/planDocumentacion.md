# 📘 Plan de Documentación - openMulita Piloto

**Fecha de creación:** 25 de marzo de 2026  
**Versión del documento:** 1.0  
**Estado del proyecto:** Alpha 1.0.1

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

## 📑 Índice de Documentación

### 1. **Introducción y Visión General**
   - 1.1. ¿Qué es openMulita?
   - 1.2. Características principales
   - 1.3. Requisitos del sistema
   - 1.4. Estructura del proyecto
   - 1.5. Objetivos del sistema

### 2. **Licencias y Créditos**
   - 2.1. Licencia Gentella (MIT)
   - 2.2. Atribuciones requeridas
   - 2.3. Librerías de terceros incluidas
   - 2.4. Dependencias Composer
   - 2.5. Licencia del proyecto openMulita

### 3. **Instalación y Configuración**
   - 3.1. Requisitos previos
   - 3.2. Descarga y clonación del proyecto
   - 3.3. Instalación del sistema
   - 3.4. Configuración de base de datos
     - 3.4.1. Archivo `configuracion/configuracion.php`
     - 3.4.2. Parámetros de conexión MySQL
   - 3.5. Configuración global
     - 3.5.1. Archivo `configuracion/globales.php`
   - 3.6. Primeros pasos con `mulita` (CLI)
   - 3.7. Verificación de instalación
   - 3.8. Solución de problemas comunes

### 4. **Arquitectura del Sistema**
   - 4.1. Patrón MVC personalizado
   - 4.2. Flujo de request
     - 4.2.1. `index.php` - Punto de entrada
     - 4.2.2. `sistema.php` - Controlador principal
     - 4.2.3. `modulos/enrutador_general.php` - Enrutador
   - 4.3. Sistema de enrutamiento modular
     - 4.3.1. Variables `$_REQUEST['modulo']`, `$_REQUEST['gestion']`
     - 4.3.2. Variables `$_POST['accion']`, `$_POST['formulario']`
   - 4.4. Gestión de sesiones y autenticación
   - 4.5. Sistema de poder de usuario (`$_SESSION['suPoder']`)

### 5. **Estructura de Directorios**

#### 5.1. `/modulos` - Core del Sistema
   - 5.1.1. Estructura estándar de un módulo
     ```
     modulos/[nombre_modulo]/
     ├── PHP/
     │   ├── controladores/
     │   ├── modelos/
     │   ├── vistas/
     │   ├── entradas/
     │   ├── orm/
     │   ├── ajax/
     │   └── log/
     ├── JS/
     ├── imagenes/
     ├── XML/
     └── log/
     ```
   - 5.1.2. Módulo `sistema` (core de usuarios y permisos)
   - 5.1.3. Módulo `perfil` (gestión de perfil de usuario)
   - 5.1.4. Módulo `integraciones` (conexiones externas)
   - 5.1.5. `enrutador_general.php` - Enrutador central

#### 5.2. `/web` - Capa Visual
   - 5.2.1. `templatePHP/` - Plantillas Gentella
     - `generico/` - Plantillas genéricas
     - `sistema/` - Plantillas del módulo sistema
   - 5.2.2. `vendors/` - Librerías JavaScript (instalación manual)
   - 5.2.3. `build/` - Archivos compilados
   - 5.2.4. `src/` - Código fuente de assets
   - 5.2.5. `css/` - Hojas de estilo personalizadas
   - 5.2.6. `js/` - Scripts JavaScript personalizados
   - 5.2.7. `imagenes/` - Recursos gráficos
   - 5.2.8. `interface.php` - Interface principal
   - 5.2.9. `dataTable.php` - Componente de tablas

#### 5.3. `/librerias` - Dependencias PHP
   - 5.3.1. `composer.json` - Configuración de Composer
   - 5.3.2. Instalación de paquetes
   - 5.3.3. Autoloading

#### 5.4. `/archivos` - Documentos y Archivos Subidos
   - 5.4.1. Estructura de almacenamiento
   - 5.4.2. Políticas de subida
   - 5.4.3. Gestión de imágenes

#### 5.5. `/_instalador` - Scripts de Instalación
   - 5.5.1. `instalacion_mysql.php` - Script de instalación DB
   - 5.5.2. `leame.rd` - Instrucciones de instalación
   - 5.5.3. `configuracion/` - Archivos de configuración de instalación

#### 5.6. `/configuracion` - Archivos de Configuración
   - 5.6.1. `configuracion.php` - Configuración general
   - 5.6.2. `globales.php` - Configuraciones globales y constantes

#### 5.7. `/temp` - Archivos Temporales
   - 5.7.1. Uso del directorio temporal
   - 5.7.2. Limpieza y mantenimiento

#### 5.8. Archivos Raíz Importantes
   - 5.8.1. `index.php` - Punto de entrada principal
   - 5.8.2. `sistema.php` - Sistema principal
   - 5.8.3. `sistema_ajax.php` - Endpoints AJAX
   - 5.8.4. `sistema_ws.php` - Web Services
   - 5.8.5. `ws.php` - Interface de Web Services
   - 5.8.6. `mulita` - CLI del sistema
   - 5.8.7. `perfil.php` - Gestión de perfil

### 6. **Interfaz Gentella**

#### 6.1. Integración de Gentella
   - 6.1.1. Versión de Gentella utilizada
   - 6.1.2. Estructura de integración
   - 6.1.3. Modificaciones realizadas

#### 6.2. Estructura de Plantillas
   - 6.2.1. `web/templatePHP/generico/form_inicio.php` - Login
   - 6.2.2. `web/templatePHP/sistema/menu_izquierda.php` - Menú lateral
   - 6.2.3. Layouts principales

#### 6.3. Componentes Disponibles
   - 6.3.1. Formularios
   - 6.3.2. Tablas de datos (DataTables)
   - 6.3.3. Calendarios (FullCalendar)
   - 6.3.4. Gráficos (Chart.js, Flot, ECharts)
   - 6.3.5. Notificaciones (PNotify)
   - 6.3.6. Validadores (Parsley)

#### 6.4. Personalización de Estilos
   - 6.4.1. CSS personalizado
   - 6.4.2. Overrides de Gentella
   - 6.4.3. Temas y colores

#### 6.5. Plugins y Librerías JavaScript
   - 6.5.1. jQuery
   - 6.5.2. Bootstrap 4
   - 6.5.3. Font Awesome
   - 6.5.4. Moment.js
   - 6.5.5. Select2
   - 6.5.6. iCheck
   - 6.5.7. Otros plugins (ver lista completa en vendors)

### 7. **Sistema de Módulos**

#### 7.1. Creación de un Nuevo Módulo
   - 7.1.1. Estructura de directorios requerida
   - 7.1.2. Archivos mínimos necesarios
   - 7.1.3. Registro del módulo

#### 7.2. Controladores
   - 7.2.1. Convención de nombres: `[modulo]_[gestion]_controlador.php`
   - 7.2.2. Método `procesar()`
   - 7.2.3. Constructor y parámetros
   - 7.2.4. Ejemplo: `sistema_sistema_controlador.php`

#### 7.3. Modelos
   - 7.3.1. Convención de nombres: `[modulo]_[modelo]_modelo.php`
   - 7.3.2. Conexión a base de datos
   - 7.3.3. Métodos CRUD
   - 7.3.4. Ejemplo: `sistema_usuarios_modelo.php`

#### 7.4. Vistas y Formularios
   - 7.4.1. Ubicación de vistas
   - 7.4.2. Variables de plantilla
   - 7.4.3. Formularios comunes

#### 7.5. Enrutamiento
   - 7.5.1. Parámetros de request
   - 7.5.2. Función `validarPost()` en `enrutador_general.php`
   - 7.5.3. Flujo de datos

### 8. **API y Web Services**

#### 8.1. `sistema_ajax.php` - Endpoints AJAX
   - 8.1.1. Estructura de requests AJAX
   - 8.1.2. Respuestas JSON
   - 8.1.3. Endpoints disponibles

#### 8.2. `sistema_ws.php` - Web Services
   - 8.2.1. Configuración de WS
   - 8.2.2. Métodos expuestos
   - 8.2.3. Autenticación en WS

#### 8.3. `ws.php` - Interface de Web Services
   - 8.3.1. Punto de entrada WS
   - 8.3.2. Formatos soportados

#### 8.4. Transacciones y Códigos Únicos
   - 8.4.1. `sistema_usuariosTransacciones_modelo.php`
   - 8.4.2. Generación de `CODIGOTRANSACCION`
   - 8.4.3. Trazabilidad de operaciones

### 9. **Gestión de Usuarios y Permisos**

#### 9.1. Modelo `sistema_usuarios_modelo.php`
   - 9.1.1. Estructura del modelo
   - 9.1.2. Métodos principales
   - 9.1.3. Array `$usuario`

#### 9.2. Sistema de Login/Salida
   - 9.2.1. Proceso de autenticación
   - 9.2.2. `loginUsuario()`
   - 9.2.3. `salidaUsuario()`
   - 9.2.4. Tipos de salida (Salida, Descanso)

#### 9.3. Poder de Usuario
   - 9.3.1. `$_SESSION['suPoder']`
   - 9.3.2. `obtenerPoderUsuario()`
   - 9.3.3. Niveles de acceso

#### 9.4. Transacciones de Usuario
   - 9.4.1. Registro de transacciones
   - 9.4.2. Logs de actividad
   - 9.4.3. Auditoría

### 10. **CLI `mulita`**

#### 10.1. Comandos Disponibles
   - 10.1.1. `php mulita instalacion` / `php mulita instalar` / `php mulita -i`
   - 10.1.2. `php mulita [puerto]` - Servidor de desarrollo
   - 10.1.3. `php mulita` - Default (puerto 2015)

#### 10.2. Instalación Vía CLI
   - 10.2.1. Ejecución de `instalacion_mysql.php`
   - 10.2.2. Configuración automática

#### 10.3. Servidor de Desarrollo
   - 10.3.1. PHP built-in server
   - 10.3.2. Configuración de puertos
   - 10.3.3. Limitaciones

#### 10.4. Limitaciones Conocidas
   - 10.4.1. Funcionalidad básica vs Artisan de Laravel
   - 10.4.2. Áreas de mejora

### 11. **Base de Datos**

#### 11.1. Esquema de la Base de Datos
   - 11.1.1. `mulita_piloto_basica`
   - 11.1.2. Tablas principales
   - 11.1.3. Relaciones

#### 11.2. Scripts de Instalación
   - 11.2.1. `_instalador/instalacion_mysql.php`
   - 11.2.2. Creación de tablas
   - 11.2.3. Datos de prueba

#### 11.3. ORM Personalizado
   - 11.3.1. `modulos/sistema/PHP/orm/`
   - 11.3.2. Patrón de acceso a datos
   - 11.3.3. Consultas preparadas

### 12. **Seguridad**

#### 12.1. Validación de Formularios
   - 12.1.1. Función `validarPost()`
   - 12.1.2. Sanitización de datos
   - 12.1.3. Valores por defecto

#### 12.2. Manejo de Sesiones
   - 12.2.1. `session_start()`
   - 12.2.2. Variables de sesión
   - 12.2.3. `session_destroy()`

#### 12.3. Encriptación de Contraseñas
   - 12.3.1. Algoritmos utilizados
   - 12.3.2. Cambio de contraseña
   - 12.3.3. Recuperación de contraseña

#### 12.4. Control de Acceso
   - 12.4.1. Por módulos
   - 12.4.2. Por gestiones
   - 12.4.3. Por acciones

#### 12.5. Headers de Seguridad
   - 12.5.1. Cache control
   - 12.5.2. Headers HTTP

### 13. **Desarrollo y Extensión**

#### 13.1. Añadir Nuevas Funcionalidades
   - 13.1.1. Crear nuevo módulo
   - 13.1.2. Añadir nuevas gestiones
   - 13.1.3. Crear nuevas acciones

#### 13.2. Integración de Nuevas Librerías
   - 13.2.1. PHP vía Composer
   - 13.2.2. JavaScript manual (vendors)
   - 13.2.3. Consideraciones futuras (npm/yarn)

#### 13.3. Buenas Prácticas del Sistema
   - 13.3.1. Convenciones de nombres
   - 13.3.2. Estructura de código
   - 13.3.3. Comentarios y documentación

#### 13.4. Limitaciones Conocidas
   - 13.4.1. Vendors JavaScript manuales
   - 13.4.2. CLI precario
   - 13.4.3. ORM básico
   - 13.4.4. Áreas de mejora

### 14. **Anexos**

#### 14.1. Glosario de Términos
   - **Módulo:** Unidad funcional independiente del sistema
   - **Gestión:** Operación dentro de un módulo
   - **Poder:** Nivel de permiso de un usuario
   - **Transacción:** Registro de operación de usuario

#### 14.2. Referencias Rápidas
   - 14.2.1. Estructura de controlador
   - 14.2.2. Estructura de modelo
   - 14.2.3. Parámetros de enrutamiento

#### 14.3. Enlaces Útiles
   - [Gentelella Documentation](https://colorlibhq.github.io/gentelella/)
   - [Bootstrap 4 Documentation](https://getbootstrap.com/docs/4.0/)
   - [Composer Documentation](https://getcomposer.org/doc/)

#### 14.4. Historial de Versiones
   - **Alpha 1.0.1:** Versión actual
   - **Próximas versiones:** Roadmap

---

## 📊 Orden Sugerido de Ejecución

| Prioridad | Sección | Tiempo Estimado | Estado |
|-----------|---------|-----------------|--------|
| 1 | 1. Introducción | 30 min | ⬜ Pendiente |
| 2 | 2. Licencias | 20 min | ⬜ Pendiente |
| 3 | 3. Instalación | 1 hora | ⬜ Pendiente |
| 4 | 5. Estructura de Directorios | 1 hora | ⬜ Pendiente |
| 5 | 4. Arquitectura | 1.5 horas | ⬜ Pendiente |
| 6 | 6. Interfaz Gentella | 1 hora | ⬜ Pendiente |
| 7 | 7. Sistema de Módulos | 2 horas | ⬜ Pendiente |
| 8 | 8. API y Web Services | 1 hora | ⬜ Pendiente |
| 9 | 9. Usuarios y Permisos | 1 hora | ⬜ Pendiente |
| 10 | 10. CLI mulita | 30 min | ⬜ Pendiente |
| 11 | 11. Base de Datos | 1 hora | ⬜ Pendiente |
| 12 | 12. Seguridad | 1 hora | ⬜ Pendiente |
| 13 | 13. Desarrollo | 1.5 horas | ⬜ Pendiente |
| 14 | 14. Anexos | 30 min | ⬜ Pendiente |

**Tiempo total estimado:** 14 horas

---

## ⚠️ Notas Importantes

### Licencia Gentella
- **Tipo:** MIT License
- **Atribución requerida:** Colorlib y Aigars Silkalns
- **Permisos:** Uso, copia, modificación, distribución, venta
- **Condición:** Mantener aviso de copyright original

### Decisiones Técnicas
1. **Vendors JavaScript:** Instalación manual sin package manager (considerar migración a npm/yarn en futuro)
2. **CLI mulita:** Funcionalidad básica, no comparable con Artisan de Laravel
3. **ORM:** Personalizado y básico, sin todas las características de ORMs modernos
4. **Composer:** Configurado pero sin dependencias actuales

### Estructura de Archivos
- **Core del sistema:** `/modulos`
- **Capa visual:** `/web`
- **Archivos subidos:** `/archivos`
- **Dependencias PHP:** `/librerias`
- **Configuración:** `/configuracion`

---

## 📝 Checklist de Documentación

- [ ] Revisar licencia Gentella y asegurar atribución correcta
- [ ] Documentar todas las librerías JavaScript en vendors
- [ ] Crear diagrama de arquitectura del sistema
- [ ] Documentar esquema completo de base de datos
- [ ] Crear ejemplos de código para cada sección
- [ ] Incluir capturas de pantalla de la interfaz
- [ ] Documentar endpoints de API completos
- [ ] Crear guía de troubleshooting
- [ ] Añadir sección de FAQs

---

## 🔗 Recursos Relacionados

- **Documentación Gentella:** `_documentacion/gentella/README.md`
- **Licencia Gentella:** `_documentacion/gentella/LICENSE.txt`
- **Configuración del proyecto:** `configuracion/configuracion.php`
- **CLI del sistema:** `mulita`

---

*Documento generado para guiar el proceso de documentación del proyecto openMulita Piloto*
