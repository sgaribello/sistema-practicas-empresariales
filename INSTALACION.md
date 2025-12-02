# 📋 Guía de Instalación Rápida

## ⚡ Instalación en 5 Pasos

### 1️⃣ Copiar Archivos
Copiar la carpeta completa a:
```
C:\xampp\htdocs\sistema-practicas
```

### 2️⃣ Iniciar XAMPP
1. Abrir XAMPP Control Panel
2. Iniciar **Apache**
3. Iniciar **MySQL**

### 3️⃣ Crear Base de Datos
1. Abrir navegador: `http://localhost/phpmyadmin`
2. Click en **"Nuevo"** (panel izquierdo)
3. Click en pestaña **"Importar"**
4. Seleccionar archivo: `sistema-practicas/database/schema.sql`
5. Click en **"Continuar"**

### 4️⃣ Acceder al Sistema
Abrir en el navegador:
```
http://localhost/sistema-practicas/frontend/index.html
```

### 5️⃣ Iniciar Sesión
**Usuario de Prueba:**
- Email: `admin@practicas.edu.co`
- Contraseña: `password123`

---

## 🎯 Acceso Directo

### URLs Importantes
- **Sistema:** http://localhost/sistema-practicas/frontend/index.html
- **phpMyAdmin:** http://localhost/phpmyadmin
- **XAMPP Panel:** C:\xampp\xampp-control.exe

---

## ❓ Problemas Comunes

### ⚠️ "No se puede conectar al servidor"
**Solución:** Verificar que Apache y MySQL estén corriendo en XAMPP

### ⚠️ "Base de datos no encontrada"
**Solución:** Importar nuevamente el archivo `database/schema.sql`

### ⚠️ "Página en blanco"
**Solución:** Verificar la ruta: debe ser `/sistema-practicas/frontend/index.html`

---

## 📱 Primer Uso

### Para Registrarte como Estudiante:
1. Click en **"Registrarse"**
2. Seleccionar **"Estudiante"**
3. Completar formulario
4. Iniciar sesión

### Para Ver Vacantes:
1. Iniciar sesión
2. Click en **"Vacantes"** en el menú
3. Explorar oportunidades

---

## 🔧 Configuración Opcional

### Cambiar Puerto de MySQL
Editar en `backend/config/Database.php`:
```php
private $host = 'localhost:3307';  // Si usas otro puerto
```

### Cambiar Contraseña de MySQL
Editar en `backend/config/Database.php`:
```php
private $password = 'tu_contraseña';
```

---

## ✅ Verificación de Instalación

1. ✅ Apache corriendo en XAMPP
2. ✅ MySQL corriendo en XAMPP
3. ✅ Base de datos `practicas_empresariales` creada
4. ✅ Archivos en `C:\xampp\htdocs\sistema-practicas`
5. ✅ Sistema accesible en navegador

---

## 🚀 ¡Listo para Usar!

El sistema está completamente funcional con:
- ✨ Autenticación segura
- 📋 Gestión de vacantes
- 👥 Sistema de postulaciones
- 📊 Panel de control
- 🔐 Roles y permisos

**¡Explora todas las funcionalidades!** 🎉
