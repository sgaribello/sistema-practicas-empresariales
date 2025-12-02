# 🎓 Sistema de Gestión de Prácticas Empresariales

Sistema integral para la gestión de prácticas empresariales que conecta estudiantes, empresas, docentes y coordinadores en un proceso automatizado y eficiente.

## 📋 Características Principales

### ✨ Funcionalidades Implementadas

#### **RF01 - Registro de Estudiantes en Práctica**
- ✅ Registro completo de información académica y personal
- ✅ Gestión de hoja de vida
- ✅ Validación de requisitos académicos

#### **RF02 - Registro de Empresas Participantes**
- ✅ Gestión de información empresarial
- ✅ Verificación por coordinación
- ✅ Estados de aprobación

#### **RF03 - Registro de Vacantes**
- ✅ Publicación de oportunidades de práctica
- ✅ Descripción detallada de perfil y funciones
- ✅ Gestión de cupos disponibles
- ✅ Aprobación por coordinación

#### **RF04 - Postulación del Estudiante**
- ✅ Sistema de postulación a vacantes
- ✅ Carta de presentación
- ✅ Validación de una postulación por vacante
- ✅ Seguimiento de estado de postulaciones

#### **RF05-RF06 - Asignación de Tutores y Docentes**
- ✅ Gestión de tutores empresariales
- ✅ Gestión de docentes asesores
- ✅ Control de capacidad de estudiantes

#### **RF07 - Planificación de la Práctica**
- ✅ Registro de objetivos y actividades
- ✅ Cronograma detallado
- ✅ Aprobación docente

#### **RF08 - Registro de Evidencias**
- ✅ Carga de documentos y archivos
- ✅ Múltiples tipos de evidencias
- ✅ Sistema de validación

#### **RF09-RF10 - Seguimiento Académico y Empresarial**
- ✅ Registro de reuniones de seguimiento
- ✅ Observaciones y recomendaciones
- ✅ Evaluación de desempeño

#### **RF11 - Evaluación del Desempeño**
- ✅ Criterios de evaluación detallados
- ✅ Evaluación por múltiples actores
- ✅ Calificación cuantitativa y cualitativa

#### **RF12 - Encuestas de Satisfacción**
- ✅ Encuestas para estudiantes, tutores y empresas
- ✅ Métricas de satisfacción
- ✅ Retroalimentación del proceso

#### **RF13 - Emisión de Certificados**
- ✅ Generación automática de certificados
- ✅ Código de verificación único
- ✅ Validación digital

#### **RF14 - Cierre de la Práctica**
- ✅ Validación de completitud
- ✅ Consolidación de evaluaciones
- ✅ Archivo de documentación

#### **RF15 - Generación de Informes**
- ✅ Informes periódicos por programa
- ✅ Estadísticas de avance
- ✅ Datos de satisfacción

#### **RF16 - Gestión de Documentación**
- ✅ Organización centralizada
- ✅ Versionamiento de documentos
- ✅ Control de acceso

#### **RF17 - Identificación de Competencias**
- ✅ Registro de competencias desarrolladas
- ✅ Niveles de logro
- ✅ Seguimiento de evolución

#### **RF18 - Acceso a Información General**
- ✅ Recursos y manuales
- ✅ Normativa y formatos
- ✅ FAQ y guías

#### **RF19 - Seguimiento de Egresados**
- ✅ Situación laboral post-práctica
- ✅ Impacto de la formación
- ✅ Vinculación con empresas

#### **RF20 - Integración con Otros Programas**
- ✅ Estructura adaptable
- ✅ Soporte múltiples programas académicos
- ✅ Esquemas personalizables

## 🛠️ Tecnologías Utilizadas

### Backend
- **PHP 7.4+** - Lenguaje del servidor
- **MySQL 8.0+** - Base de datos relacional
- **PDO** - Capa de abstracción de base de datos
- **Arquitectura MVC** - Patrón Modelo-Vista-Controlador
- **API REST** - Arquitectura de servicios

### Frontend
- **HTML5** - Estructura
- **CSS3** - Estilos y diseño responsive
- **JavaScript (Vanilla)** - Lógica del cliente
- **Font Awesome 6.4** - Iconografía
- **Diseño Responsive** - Adaptable a dispositivos móviles

### Seguridad
- **Password Hashing (BCrypt)** - Encriptación de contraseñas
- **Sesiones PHP** - Gestión de autenticación
- **Prepared Statements** - Prevención de SQL Injection
- **Input Sanitization** - Limpieza de datos
- **CORS Headers** - Control de acceso

## 📦 Instalación

### Requisitos Previos
- XAMPP (Apache + MySQL + PHP)
- Navegador web moderno
- Editor de código (opcional)

### Pasos de Instalación

#### 1. Clonar o Descargar el Proyecto
```bash
# Copiar la carpeta "sistema-practicas" a:
C:\xampp\htdocs\sistema-practicas
```

#### 2. Configurar la Base de Datos

1. Iniciar XAMPP y activar Apache y MySQL
2. Abrir phpMyAdmin en `http://localhost/phpmyadmin`
3. Crear la base de datos:
   - Click en "Nuevo" en el panel izquierdo
   - Importar el archivo: `database/schema.sql`
   - O ejecutar el script SQL completo desde la pestaña SQL

#### 3. Configurar la Conexión (Opcional)

Si tu configuración de MySQL es diferente, editar:
```php
// backend/config/Database.php
private $host = 'localhost';
private $database = 'practicas_empresariales';
private $username = 'root';
private $password = '';  // Cambiar si tienes contraseña
```

#### 4. Configurar URLs (Si usas puerto diferente)

```javascript
// frontend/js/app.js - Línea 2
const API_URL = 'http://localhost/sistema-practicas/backend';
```

```php
// backend/config/config.php - Líneas 24-25
define('APP_URL', 'http://localhost/sistema-practicas');
define('API_URL', 'http://localhost/sistema-practicas/backend');
```

#### 5. Acceder al Sistema
Abrir en el navegador:
```
http://localhost/sistema-practicas/frontend/index.html
```

## 👤 Usuarios de Prueba

El sistema incluye usuarios predefinidos para pruebas:

### Administrador
- **Email:** admin@practicas.edu.co
- **Contraseña:** password123
- **Rol:** Administrador

### Coordinador
- **Email:** coordinador@practicas.edu.co
- **Contraseña:** password123
- **Rol:** Coordinador

## 📱 Uso del Sistema

### Para Estudiantes

1. **Registro:**
   - Click en "Registrarse"
   - Seleccionar tipo "Estudiante"
   - Completar información académica
   - Código de estudiante, carrera, semestre

2. **Buscar Vacantes:**
   - Navegar a "Vacantes"
   - Aplicar filtros por ciudad, modalidad, área
   - Ver detalles de vacantes

3. **Postular:**
   - Click en una vacante
   - Revisar descripción y requisitos
   - Click en "Postular"
   - Agregar carta de presentación (opcional)

4. **Seguimiento:**
   - Ver "Mis Postulaciones"
   - Verificar estado: pendiente, en revisión, aceptada
   - Gestionar práctica activa

### Para Empresas

1. **Registro:**
   - Registrarse como "Empresa"
   - Completar información corporativa
   - Esperar aprobación de coordinación

2. **Publicar Vacantes:**
   - Click en "Nueva Vacante"
   - Describir oportunidad
   - Definir perfil y requisitos
   - Publicar (requiere aprobación)

3. **Gestionar Postulaciones:**
   - Ver candidatos postulados
   - Revisar perfiles
   - Preseleccionar estudiantes

### Para Docentes

1. **Acceso:**
   - Iniciar sesión con credenciales institucionales
   - Ver estudiantes asignados

2. **Seguimiento:**
   - Registrar reuniones
   - Agregar observaciones
   - Evaluar desempeño

3. **Evaluación:**
   - Calificar por criterios
   - Generar reportes
   - Aprobar documentación

### Para Coordinadores

1. **Gestión:**
   - Aprobar empresas
   - Aprobar vacantes
   - Asignar docentes asesores

2. **Supervisión:**
   - Ver todas las prácticas
   - Generar reportes
   - Gestionar programas académicos

## 📂 Estructura del Proyecto

```
sistema-practicas/
│
├── backend/
│   ├── config/
│   │   ├── Database.php          # Conexión a BD
│   │   ├── config.php             # Configuración general
│   │   └── Helper.php             # Funciones auxiliares
│   │
│   ├── models/
│   │   ├── Usuario.php            # Modelo Usuario
│   │   ├── Estudiante.php         # Modelo Estudiante
│   │   ├── Empresa.php            # Modelo Empresa
│   │   ├── Vacante.php            # Modelo Vacante
│   │   ├── Postulacion.php        # Modelo Postulación
│   │   └── Practica.php           # Modelo Práctica
│   │
│   ├── controllers/
│   │   ├── AuthController.php     # Autenticación
│   │   ├── EstudianteController.php
│   │   └── VacanteController.php
│   │
│   └── middleware/
│       └── AuthMiddleware.php     # Middleware de auth
│
├── frontend/
│   ├── index.html                 # Página principal
│   ├── css/
│   │   └── styles.css             # Estilos
│   ├── js/
│   │   └── app.js                 # Lógica frontend
│   └── assets/                    # Recursos multimedia
│
├── database/
│   └── schema.sql                 # Script de BD
│
└── README.md                      # Este archivo
```

## 🔒 Seguridad

### Implementado
- ✅ Contraseñas hasheadas con BCrypt (cost 12)
- ✅ Prepared statements (prevención SQL injection)
- ✅ Sanitización de inputs
- ✅ Validación de sesiones
- ✅ Timeout de sesión (1 hora)
- ✅ Control de acceso por roles
- ✅ Log de auditoría completo

### Recomendaciones para Producción
- Activar HTTPS
- Configurar `session.cookie_secure = 1`
- Implementar rate limiting
- Configurar CORS específico
- Desactivar `display_errors`
- Implementar backup automático

## 🐛 Solución de Problemas

### Error de Conexión a Base de Datos
```
Error: PDO connection failed
```
**Solución:**
1. Verificar que MySQL esté corriendo en XAMPP
2. Verificar credenciales en `backend/config/Database.php`
3. Verificar que la base de datos existe

### Error 404 en API
```
Error: Cannot connect to server
```
**Solución:**
1. Verificar que Apache esté corriendo
2. Verificar la URL en `frontend/js/app.js`
3. Verificar la ruta del proyecto en htdocs

### Error de CORS
```
Error: CORS policy blocked
```
**Solución:**
- Los headers CORS ya están configurados en `backend/config/config.php`
- Si persiste, verificar configuración de Apache

### Sesión No Se Mantiene
```
Error: Session expired
```
**Solución:**
1. Verificar que cookies estén habilitadas
2. Verificar `session.cookie_httponly` en config
3. Aumentar `SESSION_LIFETIME` si es necesario

## 📊 Base de Datos

### Tablas Principales
- **usuarios** - Autenticación y datos básicos
- **estudiantes** - Información académica
- **empresas** - Datos empresariales
- **vacantes** - Oportunidades de práctica
- **postulaciones** - Aplicaciones a vacantes
- **practicas** - Prácticas activas
- **seguimiento_academico** - Seguimiento docente
- **seguimiento_empresarial** - Seguimiento tutor
- **evaluaciones_desempeno** - Calificaciones
- **certificados** - Certificaciones

### Relaciones
- Usuario → Estudiante (1:1)
- Usuario → Docente Asesor (1:1)
- Usuario → Tutor Empresarial (1:1)
- Empresa → Vacantes (1:N)
- Vacante → Postulaciones (1:N)
- Estudiante → Postulaciones (1:N)
- Práctica → Seguimientos (1:N)
- Práctica → Evaluaciones (1:N)

## 🚀 Características Avanzadas

### Sistema de Roles
- Administrador - Acceso total
- Coordinador - Gestión y aprobaciones
- Docente Asesor - Seguimiento académico
- Tutor Empresarial - Seguimiento empresarial
- Estudiante - Gestión propia
- Empresa - Gestión de vacantes

### Auditoría
Todas las acciones críticas quedan registradas:
- Usuario que realizó la acción
- Fecha y hora
- Tabla afectada
- Datos anteriores y nuevos
- IP y User Agent

### Notificaciones
Sistema de toast notifications:
- Success (verde)
- Error (rojo)
- Warning (amarillo)
- Info (azul)

## 📈 Próximas Mejoras

- [ ] Sistema de notificaciones por email
- [ ] Chat en tiempo real
- [ ] Firma digital de documentos
- [ ] Reportes en PDF
- [ ] Dashboard con gráficos
- [ ] App móvil
- [ ] Integración con calendario
- [ ] Sistema de mensajería interna

## 👨‍💻 Desarrollo

### Agregar Nuevo Modelo
1. Crear archivo en `backend/models/NombreModelo.php`
2. Extender funcionalidad de Database
3. Implementar métodos CRUD

### Agregar Nuevo Controlador
1. Crear archivo en `backend/controllers/NombreController.php`
2. Implementar métodos de API
3. Usar AuthMiddleware para proteger rutas

### Agregar Nueva Vista
1. Agregar sección en `frontend/index.html`
2. Agregar función load en `frontend/js/app.js`
3. Agregar estilos en `frontend/css/styles.css`

## 📄 Licencia

Este proyecto es de código abierto para fines educativos.

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Para cambios importantes:
1. Fork el proyecto
2. Crea una rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre un Pull Request

## 📞 Soporte

Para soporte o preguntas:
- Revisar documentación
- Verificar issues comunes
- Contactar al administrador del sistema

---

**Desarrollado con ❤️ para la gestión eficiente de prácticas empresariales**

*Sistema de Gestión de Prácticas Empresariales v1.0.0*
