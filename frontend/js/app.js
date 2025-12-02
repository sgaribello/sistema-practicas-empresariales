// ===== CONFIGURACIÓN =====
const API_URL = 'http://localhost/sistema-practicas/backend';
let currentUser = null;
let currentVacante = null;

// ===== INICIALIZACIÓN =====
document.addEventListener('DOMContentLoaded', () => {
    checkSession();
    setupEventListeners();
});

// ===== CONFIGURAR EVENT LISTENERS =====
function setupEventListeners() {
    // Formulario de login
    document.getElementById('login-form').addEventListener('submit', handleLogin);
    
    // Formulario de registro
    document.getElementById('register-form').addEventListener('submit', handleRegister);
    
    // Cambiar tipo de usuario en registro
    document.getElementById('register-tipo').addEventListener('change', (e) => {
        const estudianteFields = document.getElementById('estudiante-fields');
        const docenteFields = document.getElementById('docente-fields');
        const empresaFields = document.getElementById('empresa-fields');
        
        // Ocultar todos los campos
        estudianteFields.style.display = 'none';
        docenteFields.style.display = 'none';
        empresaFields.style.display = 'none';
        
        // Mostrar campos según el tipo seleccionado
        if (e.target.value === 'estudiante') {
            estudianteFields.style.display = 'block';
        } else if (e.target.value === 'docente') {
            docenteFields.style.display = 'block';
        } else if (e.target.value === 'empresa') {
            empresaFields.style.display = 'block';
        }
    });
    
    // Formulario de perfil
    document.getElementById('perfil-form').addEventListener('submit', handleUpdateProfile);
}

// ===== AUTENTICACIÓN =====
function showLoginForm() {
    document.getElementById('login-form').style.display = 'block';
    document.getElementById('register-form').style.display = 'none';
    document.querySelectorAll('.auth-tab')[0].classList.add('active');
    document.querySelectorAll('.auth-tab')[1].classList.remove('active');
}

function showRegisterForm() {
    document.getElementById('login-form').style.display = 'none';
    document.getElementById('register-form').style.display = 'block';
    document.querySelectorAll('.auth-tab')[0].classList.remove('active');
    document.querySelectorAll('.auth-tab')[1].classList.add('active');
}

async function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    try {
        const response = await fetch(`${API_URL}/controllers/AuthController.php?action=login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Bienvenido al sistema', 'success');
            currentUser = data.data.usuario;
            showApp();
            loadDashboard();
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al conectar con el servidor', 'error');
    }
}

async function handleRegister(e) {
    e.preventDefault();
    
    const password = document.getElementById('register-password').value;
    const confirmPassword = document.getElementById('register-confirm-password').value;
    const tipoUsuario = document.getElementById('register-tipo').value;
    
    if (!tipoUsuario) {
        showToast('Por favor selecciona el tipo de usuario', 'error');
        return;
    }
    
    if (password !== confirmPassword) {
        showToast('Las contraseñas no coinciden', 'error');
        return;
    }
    
    if (password.length < 6) {
        showToast('La contraseña debe tener al menos 6 caracteres', 'error');
        return;
    }
    
    const data = {
        nombre: document.getElementById('register-nombre').value,
        apellido: document.getElementById('register-apellido').value,
        email: document.getElementById('register-email').value,
        telefono: document.getElementById('register-telefono').value,
        password: password
    };
    
    let endpoint = '';
    
    // Validar campos según tipo de usuario
    if (tipoUsuario === 'estudiante') {
        const codigoEstudiante = document.getElementById('register-codigo').value;
        const carrera = document.getElementById('register-carrera').value;
        
        if (!codigoEstudiante || !carrera) {
            showToast('Por favor completa todos los campos de estudiante', 'error');
            return;
        }
        
        data.codigo_estudiante = codigoEstudiante;
        data.carrera = carrera;
        data.nivel_academico = document.getElementById('register-nivel').value;
        data.semestre = document.getElementById('register-semestre').value || 1;
        endpoint = `${API_URL}/registro.php`;
        
    } else if (tipoUsuario === 'docente') {
        const codigoDocente = document.getElementById('register-codigo-docente').value;
        const departamento = document.getElementById('register-departamento').value;
        
        if (!codigoDocente || !departamento) {
            showToast('Por favor completa todos los campos de docente', 'error');
            return;
        }
        
        data.codigo_docente = codigoDocente;
        data.departamento = departamento;
        data.especialidad = document.getElementById('register-especialidad').value;
        endpoint = `${API_URL}/registro_docente.php`;
        
    } else if (tipoUsuario === 'empresa') {
        const nit = document.getElementById('register-nit').value;
        const razonSocial = document.getElementById('register-razon-social').value;
        const sector = document.getElementById('register-sector').value;
        
        if (!nit || !razonSocial || !sector) {
            showToast('Por favor completa todos los campos de empresa', 'error');
            return;
        }
        
        data.nit = nit;
        data.razon_social = razonSocial;
        data.sector = sector;
        data.direccion = document.getElementById('register-direccion').value;
        data.sitio_web = document.getElementById('register-sitio-web').value;
        endpoint = `${API_URL}/registro_empresa.php`;
    }
    
    try {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('¡Registro exitoso! Bienvenido al sistema', 'success');
            currentUser = result.user;
            showApp();
            loadDashboard();
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al registrar usuario', 'error');
    }
}

async function checkSession() {
    try {
        const response = await fetch(`${API_URL}/controllers/AuthController.php?action=check`, {
            method: 'GET'
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.data.usuario;
            showApp();
            loadDashboard();
        }
    } catch (error) {
        console.log('No hay sesión activa');
    }
}

async function logout() {
    try {
        await fetch(`${API_URL}/controllers/AuthController.php?action=logout`, {
            method: 'POST'
        });
        
        currentUser = null;
        document.getElementById('app-container').style.display = 'none';
        document.getElementById('login-screen').style.display = 'flex';
        showToast('Sesión cerrada', 'info');
    } catch (error) {
        console.error('Error:', error);
    }
}

// ===== MOSTRAR APLICACIÓN =====
function showApp() {
    document.getElementById('login-screen').style.display = 'none';
    document.getElementById('app-container').style.display = 'block';
    
    // Actualizar información del usuario
    document.getElementById('user-name').textContent = `${currentUser.nombre} ${currentUser.apellido}`;
    document.getElementById('user-role').textContent = currentUser.nombre_rol || currentUser.rol;
    
    // Agregar clase de rol al body para mostrar/ocultar elementos
    const rolClass = `rol-${currentUser.id_rol}`;
    document.body.className = rolClass;
    
    // Personalizar menú según el rol
    customizeMenuByRole(currentUser.id_rol);
    
    // Cargar perfil
    loadProfile();
}

function customizeMenuByRole(idRol) {
    // Obtener todos los enlaces del menú
    const linkInicio = document.querySelector('a[href="#dashboard"]');
    const linkVacantes = document.querySelector('a[href="#vacantes"]');
    const linkPostulaciones = document.querySelector('a[href="#postulaciones"]');
    const linkPracticas = document.querySelector('a[href="#practicas"]');
    const linkPerfil = document.querySelector('a[href="#perfil"]');
    
    console.log('Rol del usuario:', idRol);
    console.log('Enlaces encontrados:', {linkInicio, linkVacantes, linkPostulaciones, linkPracticas, linkPerfil});
    
    // Mostrar todos primero con el estilo correcto
    [linkInicio, linkVacantes, linkPostulaciones, linkPracticas, linkPerfil].forEach(link => {
        if (link) {
            link.style.display = '';
            link.style.visibility = 'visible';
        }
    });
    
    // Ocultar según el rol
    if (idRol === 5) { // Estudiante - VE TODO
        // No ocultar nada, el estudiante ve todo
        console.log('Usuario estudiante - mostrar todo');
    } else if (idRol === 3) { // Docente
        if (linkVacantes) linkVacantes.style.display = 'none';
        if (linkPostulaciones) linkPostulaciones.style.display = 'none';
        console.log('Usuario docente - ocultar vacantes y postulaciones');
    } else if (idRol === 6) { // Empresa
        if (linkPostulaciones) linkPostulaciones.style.display = 'none';
        if (linkPracticas) linkPracticas.style.display = 'none';
        console.log('Usuario empresa - ocultar postulaciones y prácticas');
    }
    // Admin/Coordinador ven todo
}

// ===== NAVEGACIÓN =====
function showSection(sectionName) {
    // Ocultar todas las secciones
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
    });
    
    // Mostrar sección seleccionada
    document.getElementById(`${sectionName}-section`).classList.add('active');
    
    // Actualizar nav links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.closest('.nav-link').classList.add('active');
    
    // Cargar datos según la sección
    switch(sectionName) {
        case 'dashboard':
            loadDashboard();
            break;
        case 'vacantes':
            loadVacantes();
            break;
        case 'postulaciones':
            loadPostulaciones();
            break;
        case 'practicas':
            loadPracticas();
            break;
    }
}

// ===== DASHBOARD =====
async function loadDashboard() {
    try {
        const idRol = currentUser.id_rol;
        
        // Personalizar dashboard según el rol
        if (idRol === 5) { // Estudiante
            loadEstudianteDashboard();
        } else if (idRol === 3) { // Docente
            loadDocenteDashboard();
        } else if (idRol === 6) { // Empresa
            loadEmpresaDashboard();
        } else { // Admin o Coordinador
            loadAdminDashboard();
        }
    } catch (error) {
        console.error('Error al cargar dashboard:', error);
    }
}

function loadEstudianteDashboard() {
    // Dashboard para estudiantes
    document.getElementById('total-vacantes').textContent = '22';
    document.getElementById('total-postulaciones').textContent = '0';
    document.getElementById('total-practicas').textContent = '0';
    document.getElementById('total-notificaciones').textContent = '3';
}

function loadDocenteDashboard() {
    // Dashboard para docentes
    document.getElementById('total-vacantes').textContent = '0';
    document.getElementById('total-postulaciones').textContent = '0';
    document.getElementById('total-practicas').textContent = '0';
    document.getElementById('total-notificaciones').textContent = '2';
}

function loadEmpresaDashboard() {
    // Dashboard para empresas
    document.getElementById('total-vacantes').textContent = '0';
    document.getElementById('total-postulaciones').textContent = '0';
    document.getElementById('total-practicas').textContent = '0';
    document.getElementById('total-notificaciones').textContent = '1';
}

function loadAdminDashboard() {
    // Dashboard para administradores
    document.getElementById('total-vacantes').textContent = '22';
    document.getElementById('total-postulaciones').textContent = '15';
    document.getElementById('total-practicas').textContent = '8';
    document.getElementById('total-notificaciones').textContent = '12';
}

// ===== VACANTES =====
async function loadVacantes() {
    try {
        const response = await fetch(`${API_URL}/controllers/VacanteController.php?action=listar`);
        const data = await response.json();
        
        if (data.success) {
            displayVacantes(data.data.vacantes);
        } else {
            showToast('Error al cargar vacantes', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al conectar con el servidor', 'error');
    }
}

function displayVacantes(vacantes) {
    const container = document.getElementById('vacantes-list');
    
    if (!vacantes || vacantes.length === 0) {
        container.innerHTML = '<div class="card"><div class="card-body"><p class="text-center">No hay vacantes disponibles</p></div></div>';
        return;
    }
    
    container.innerHTML = vacantes.map(vacante => `
        <div class="vacante-card" onclick="showVacanteDetail(${vacante.id_vacante})">
            <div class="vacante-header">
                <h3>${vacante.titulo}</h3>
                <div class="vacante-empresa">
                    <i class="fas fa-building"></i>
                    <span>${vacante.razon_social}</span>
                </div>
            </div>
            <div class="vacante-body">
                <div class="vacante-info">
                    <div class="vacante-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>${vacante.ciudad || 'No especificada'}</span>
                    </div>
                    <div class="vacante-info-item">
                        <i class="fas fa-clock"></i>
                        <span>${vacante.duracion_meses} meses</span>
                    </div>
                    <div class="vacante-info-item">
                        <i class="fas fa-laptop-house"></i>
                        <span>${vacante.tipo_modalidad}</span>
                    </div>
                </div>
                <div class="vacante-descripcion">
                    ${vacante.descripcion.substring(0, 150)}...
                </div>
            </div>
            <div class="vacante-footer">
                <span class="badge badge-success">
                    <i class="fas fa-check-circle"></i> Activa
                </span>
                <span class="badge badge-info">
                    ${vacante.cupos_disponibles} cupo(s)
                </span>
            </div>
        </div>
    `).join('');
}

async function showVacanteDetail(id) {
    try {
        const response = await fetch(`${API_URL}/controllers/VacanteController.php?action=detalle&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            currentVacante = data.data.vacante;
            displayVacanteModal(currentVacante);
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al cargar detalle de vacante', 'error');
    }
}

function displayVacanteModal(vacante) {
    document.getElementById('modal-vacante-titulo').textContent = vacante.titulo;
    document.getElementById('modal-vacante-body').innerHTML = `
        <div class="vacante-detail">
            <p><strong><i class="fas fa-building"></i> Empresa:</strong> ${vacante.razon_social}</p>
            <p><strong><i class="fas fa-industry"></i> Sector:</strong> ${vacante.sector_economico || 'No especificado'}</p>
            <p><strong><i class="fas fa-map-marker-alt"></i> Ciudad:</strong> ${vacante.ciudad || 'No especificada'}</p>
            <p><strong><i class="fas fa-laptop-house"></i> Modalidad:</strong> ${vacante.tipo_modalidad}</p>
            <p><strong><i class="fas fa-clock"></i> Duración:</strong> ${vacante.duracion_meses} meses</p>
            <p><strong><i class="fas fa-calendar"></i> Horario:</strong> ${vacante.horario || 'No especificado'}</p>
            
            <hr style="margin: 20px 0; border: 1px solid var(--border-color);">
            
            <h3><i class="fas fa-file-alt"></i> Descripción</h3>
            <p>${vacante.descripcion}</p>
            
            <h3><i class="fas fa-list-check"></i> Requisitos</h3>
            <p>${vacante.requisitos || 'No especificados'}</p>
            
            <h3><i class="fas fa-tasks"></i> Funciones</h3>
            <p>${vacante.funciones || 'No especificadas'}</p>
            
            <h3><i class="fas fa-user-graduate"></i> Perfil Requerido</h3>
            <p>${vacante.perfil_requerido || 'No especificado'}</p>
        </div>
    `;
    
    openModal('vacante-modal');
}

async function postularVacante() {
    if (!currentVacante) {
        showToast('No se ha seleccionado ninguna vacante', 'error');
        return;
    }
    
    if (!currentUser) {
        showToast('Debes iniciar sesión para postularte', 'error');
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/controllers/EstudianteController.php?action=postular`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id_vacante: currentVacante.id_vacante,
                carta_presentacion: 'Carta de presentación generada automáticamente'
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('¡Postulación enviada exitosamente!', 'success');
            closeModal('vacante-modal');
            loadPostulaciones();
            loadVacantes(); // Recargar vacantes para actualizar cupos
        } else {
            showToast(data.message || 'Error al procesar la postulación', 'error');
            console.error('Error en postulación:', data);
        }
    } catch (error) {
        console.error('Error completo:', error);
        showToast('Error al procesar la solicitud. Intenta nuevamente', 'error');
    }
}

function filtrarVacantes() {
    const ciudad = document.getElementById('filter-ciudad').value;
    const modalidad = document.getElementById('filter-modalidad').value;
    
    let url = `${API_URL}/controllers/VacanteController.php?action=listar`;
    if (ciudad) url += `&ciudad=${ciudad}`;
    if (modalidad) url += `&modalidad=${modalidad}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayVacantes(data.data.vacantes);
            }
        })
        .catch(error => console.error('Error:', error));
}

// ===== POSTULACIONES =====
async function loadPostulaciones() {
    try {
        const response = await fetch(`${API_URL}/controllers/EstudianteController.php?action=postulaciones`);
        const data = await response.json();
        
        if (data.success) {
            displayPostulaciones(data.data.postulaciones);
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al cargar postulaciones', 'error');
    }
}

function displayPostulaciones(postulaciones) {
    const container = document.getElementById('postulaciones-list');
    
    if (!postulaciones || postulaciones.length === 0) {
        container.innerHTML = '<div class="card"><div class="card-body"><p class="text-center">No tienes postulaciones aún</p></div></div>';
        return;
    }
    
    const estadoColors = {
        'pendiente': 'warning',
        'en_revision': 'info',
        'preseleccionado': 'success',
        'rechazada': 'danger',
        'aceptada': 'success'
    };
    
    container.innerHTML = `
        <table>
            <thead>
                <tr>
                    <th>Vacante</th>
                    <th>Empresa</th>
                    <th>Ciudad</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                ${postulaciones.map(post => `
                    <tr>
                        <td><strong>${post.vacante_titulo}</strong></td>
                        <td>${post.empresa_nombre}</td>
                        <td>${post.ciudad || 'N/A'}</td>
                        <td>${new Date(post.fecha_postulacion).toLocaleDateString()}</td>
                        <td>
                            <span class="badge badge-${estadoColors[post.estado] || 'secondary'}">
                                ${post.estado.replace('_', ' ')}
                            </span>
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
}

// ===== PRÁCTICAS =====
async function loadPracticas() {
    const container = document.getElementById('practicas-list');
    container.innerHTML = '<div class="card"><div class="card-body"><p class="text-center">Función en desarrollo</p></div></div>';
}

// ===== PERFIL =====
async function loadProfile() {
    if (currentUser.rol === 'Estudiante') {
        try {
            const response = await fetch(`${API_URL}/controllers/EstudianteController.php?action=perfil`);
            const data = await response.json();
            
            if (data.success) {
                const estudiante = data.data.estudiante;
                document.getElementById('perfil-nombre').value = estudiante.nombre;
                document.getElementById('perfil-apellido').value = estudiante.apellido;
                document.getElementById('perfil-email').value = estudiante.email;
                document.getElementById('perfil-telefono').value = estudiante.telefono || '';
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }
}

async function handleUpdateProfile(e) {
    e.preventDefault();
    
    const data = {
        nombre: document.getElementById('perfil-nombre').value,
        apellido: document.getElementById('perfil-apellido').value,
        telefono: document.getElementById('perfil-telefono').value
    };
    
    try {
        const response = await fetch(`${API_URL}/controllers/EstudianteController.php?action=actualizar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Perfil actualizado exitosamente', 'success');
            currentUser.nombre = data.nombre;
            currentUser.apellido = data.apellido;
            document.getElementById('user-name').textContent = `${data.nombre} ${data.apellido}`;
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al actualizar perfil', 'error');
    }
}

// ===== MODALES =====
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// ===== NOTIFICACIONES (TOAST) =====
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icon = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    }[type] || 'fa-info-circle';
    
    toast.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;
    
    document.getElementById('toast-container').appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ===== CERRAR MODAL AL HACER CLIC FUERA =====
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
    }
});
