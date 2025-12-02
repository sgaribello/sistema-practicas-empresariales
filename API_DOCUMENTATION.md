# 🔌 Documentación de API REST

## Base URL
```
http://localhost/sistema-practicas/backend
```

---

## 🔐 Autenticación

### Login
**POST** `/controllers/AuthController.php?action=login`

**Request Body:**
```json
{
  "email": "usuario@ejemplo.com",
  "password": "contraseña"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Inicio de sesión exitoso",
  "data": {
    "usuario": {
      "id": 1,
      "email": "usuario@ejemplo.com",
      "nombre": "Juan",
      "apellido": "Pérez",
      "rol": "Estudiante"
    }
  }
}
```

---

### Registro
**POST** `/controllers/AuthController.php?action=register`

**Request Body:**
```json
{
  "tipo_usuario": "estudiante",
  "nombre": "Juan",
  "apellido": "Pérez",
  "email": "juan@ejemplo.com",
  "telefono": "3001234567",
  "password": "contraseña123",
  "codigo_estudiante": "2020001",
  "carrera": "Ingeniería de Sistemas",
  "nivel_academico": "pregrado",
  "semestre": 8
}
```

**Response:**
```json
{
  "success": true,
  "message": "Usuario registrado exitosamente",
  "data": {
    "user_id": 10
  }
}
```

---

### Verificar Sesión
**GET** `/controllers/AuthController.php?action=check`

**Response:**
```json
{
  "success": true,
  "message": "Sesión activa",
  "data": {
    "usuario": {
      "id": 1,
      "email": "usuario@ejemplo.com",
      "nombre": "Juan",
      "apellido": "Pérez",
      "rol": "Estudiante"
    }
  }
}
```

---

### Cerrar Sesión
**POST** `/controllers/AuthController.php?action=logout`

**Response:**
```json
{
  "success": true,
  "message": "Sesión cerrada exitosamente"
}
```

---

## 👨‍🎓 Estudiantes

### Obtener Perfil
**GET** `/controllers/EstudianteController.php?action=perfil`

**Headers:** `Cookie: PHPSESSID=...` (requiere sesión activa)

**Response:**
```json
{
  "success": true,
  "message": "Perfil obtenido",
  "data": {
    "estudiante": {
      "id_estudiante": 1,
      "codigo_estudiante": "2020001",
      "carrera": "Ingeniería de Sistemas",
      "semestre": 8,
      "nombre": "Juan",
      "apellido": "Pérez",
      "email": "juan@ejemplo.com"
    }
  }
}
```

---

### Actualizar Perfil
**PUT/POST** `/controllers/EstudianteController.php?action=actualizar`

**Request Body:**
```json
{
  "nombre": "Juan Carlos",
  "apellido": "Pérez García",
  "telefono": "3009876543",
  "carrera": "Ingeniería de Sistemas",
  "semestre": 9
}
```

---

### Obtener Postulaciones
**GET** `/controllers/EstudianteController.php?action=postulaciones`

**Response:**
```json
{
  "success": true,
  "message": "Postulaciones obtenidas",
  "data": {
    "postulaciones": [
      {
        "id_postulacion": 1,
        "vacante_titulo": "Desarrollador Web",
        "empresa_nombre": "Tech Solutions",
        "estado": "pendiente",
        "fecha_postulacion": "2025-01-15"
      }
    ]
  }
}
```

---

### Postular a Vacante
**POST** `/controllers/EstudianteController.php?action=postular`

**Request Body:**
```json
{
  "id_vacante": 5,
  "carta_presentacion": "Me interesa esta oportunidad porque..."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Postulación enviada exitosamente",
  "data": {
    "postulacion_id": 12
  }
}
```

---

## 💼 Vacantes

### Listar Vacantes
**GET** `/controllers/VacanteController.php?action=listar`

**Query Parameters:**
- `page` (opcional): Número de página (default: 1)
- `limit` (opcional): Resultados por página (default: 10)
- `ciudad` (opcional): Filtrar por ciudad
- `area` (opcional): Filtrar por área
- `modalidad` (opcional): presencial, remoto, hibrido

**Ejemplo:**
```
GET /controllers/VacanteController.php?action=listar&ciudad=Bogotá&modalidad=remoto
```

**Response:**
```json
{
  "success": true,
  "message": "Vacantes obtenidas",
  "data": {
    "vacantes": [
      {
        "id_vacante": 1,
        "titulo": "Desarrollador Web Junior",
        "descripcion": "Desarrollo de aplicaciones...",
        "razon_social": "Tech Solutions",
        "ciudad": "Bogotá",
        "tipo_modalidad": "remoto",
        "duracion_meses": 6,
        "cupos_disponibles": 2,
        "estado": "activa"
      }
    ]
  }
}
```

---

### Detalle de Vacante
**GET** `/controllers/VacanteController.php?action=detalle&id={id}`

**Response:**
```json
{
  "success": true,
  "message": "Vacante obtenida",
  "data": {
    "vacante": {
      "id_vacante": 1,
      "titulo": "Desarrollador Web Junior",
      "descripcion": "Desarrollo de aplicaciones web modernas...",
      "requisitos": "PHP, MySQL, JavaScript",
      "funciones": "Programación, testing, documentación",
      "razon_social": "Tech Solutions",
      "sector_economico": "Tecnología",
      "ciudad": "Bogotá",
      "tipo_modalidad": "remoto",
      "horario": "Lunes a Viernes 8am-5pm",
      "duracion_meses": 6,
      "cupos_disponibles": 2,
      "total_postulaciones": 5
    }
  }
}
```

---

### Crear Vacante
**POST** `/controllers/VacanteController.php?action=crear`

**Roles:** Empresa, Coordinador, Administrador

**Request Body:**
```json
{
  "id_empresa": 1,
  "titulo": "Analista de Datos",
  "descripcion": "Análisis y visualización de datos",
  "requisitos": "Excel, SQL, Python básico",
  "funciones": "Análisis de datos, reportes",
  "perfil_requerido": "Estudiante de último semestre",
  "nivel_formacion": "Pregrado",
  "area_conocimiento": "Análisis de Datos",
  "horario": "Lunes a Viernes 9am-6pm",
  "duracion_meses": 5,
  "tipo_modalidad": "hibrido",
  "ciudad": "Medellín",
  "cupos_disponibles": 1,
  "fecha_cierre": "2025-03-30"
}
```

---

### Actualizar Vacante
**PUT/POST** `/controllers/VacanteController.php?action=actualizar&id={id}`

**Request Body:** (mismos campos que crear, solo los que se actualizan)

---

### Aprobar Vacante
**POST** `/controllers/VacanteController.php?action=aprobar&id={id}`

**Roles:** Coordinador, Administrador

**Response:**
```json
{
  "success": true,
  "message": "Vacante aprobada exitosamente"
}
```

---

### Postulaciones de Vacante
**GET** `/controllers/VacanteController.php?action=postulaciones&id={id}`

**Roles:** Empresa, Coordinador, Administrador

**Response:**
```json
{
  "success": true,
  "message": "Postulaciones obtenidas",
  "data": {
    "postulaciones": [
      {
        "id_postulacion": 1,
        "codigo_estudiante": "2020001",
        "nombre": "Juan",
        "apellido": "Pérez",
        "email": "juan@ejemplo.com",
        "carrera": "Ingeniería de Sistemas",
        "semestre": 8,
        "promedio_acumulado": 4.2,
        "estado": "pendiente",
        "fecha_postulacion": "2025-01-15"
      }
    ]
  }
}
```

---

## 📊 Códigos de Estado HTTP

| Código | Significado |
|--------|-------------|
| 200 | OK - Solicitud exitosa |
| 201 | Created - Recurso creado |
| 400 | Bad Request - Datos inválidos |
| 401 | Unauthorized - No autenticado |
| 403 | Forbidden - Sin permisos |
| 404 | Not Found - Recurso no encontrado |
| 405 | Method Not Allowed - Método HTTP incorrecto |
| 409 | Conflict - Conflicto (ej: email duplicado) |
| 500 | Internal Server Error - Error del servidor |

---

## 🔒 Autenticación y Sesiones

### Sesión PHP
La autenticación se maneja mediante sesiones PHP. Después del login exitoso:
- Se crea una sesión con `PHPSESSID`
- Las cookies se envían automáticamente en las siguientes peticiones
- La sesión expira después de 1 hora de inactividad

### Protección de Rutas
Algunas rutas requieren autenticación y roles específicos:
- `AuthMiddleware::checkAuth()` - Verifica sesión activa
- `AuthMiddleware::checkRole(['rol1', 'rol2'])` - Verifica permisos

---

## 🛠️ Uso con JavaScript (Fetch)

### Ejemplo: Login
```javascript
const response = await fetch('http://localhost/sistema-practicas/backend/controllers/AuthController.php?action=login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    email: 'usuario@ejemplo.com',
    password: 'contraseña'
  })
});

const data = await response.json();
console.log(data);
```

### Ejemplo: Obtener Vacantes
```javascript
const response = await fetch('http://localhost/sistema-practicas/backend/controllers/VacanteController.php?action=listar&ciudad=Bogotá');
const data = await response.json();

if (data.success) {
  console.log(data.data.vacantes);
}
```

---

## 📝 Notas Adicionales

### CORS
Los headers CORS están configurados para permitir:
- Todos los orígenes (`*`)
- Métodos: GET, POST, PUT, DELETE, OPTIONS
- Headers: Content-Type, Authorization, X-Requested-With

### Formato de Respuesta
Todas las respuestas siguen el formato:
```json
{
  "success": boolean,
  "message": string,
  "data": object | null
}
```

### Validación
- Todos los inputs son sanitizados
- Se usan prepared statements
- Las contraseñas se hashean con BCrypt (cost 12)

---

## 🚀 Endpoints Adicionales

Otros controladores disponibles (en desarrollo):
- `EmpresaController.php` - Gestión de empresas
- `PracticaController.php` - Gestión de prácticas
- `SeguimientoController.php` - Seguimiento académico
- `EvaluacionController.php` - Evaluaciones

---

**Documentación API v1.0 - Sistema de Prácticas Empresariales**
