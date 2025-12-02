<?php
/**
 * Punto de entrada principal de la API
 * Archivo index.php en el directorio backend
 */
require_once __DIR__ . '/config/config.php';

// Mensaje de bienvenida
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API - Sistema de Prácticas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .status {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-icon {
            font-size: 1.5rem;
        }
        
        .endpoints {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .endpoints h2 {
            color: #334155;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .endpoint {
            background: white;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .method {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.85rem;
            min-width: 60px;
            text-align: center;
        }
        
        .method.get { background: #10b981; }
        .method.post { background: #f59e0b; }
        .method.put { background: #06b6d4; }
        .method.delete { background: #ef4444; }
        
        .endpoint-path {
            flex: 1;
            color: #475569;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        
        .info-box {
            background: #eff6ff;
            border: 2px solid #3b82f6;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .info-box h3 {
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        .info-box ul {
            list-style: none;
            padding-left: 0;
        }
        
        .info-box li {
            padding: 8px 0;
            color: #475569;
        }
        
        .info-box li::before {
            content: "✓ ";
            color: #10b981;
            font-weight: bold;
            margin-right: 8px;
        }
        
        .footer {
            text-align: center;
            color: #64748b;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
        }
        
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 15px;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎓 API del Sistema</h1>
        <p class="subtitle">Sistema de Gestión de Prácticas Empresariales</p>
        
        <div class="status">
            <span class="status-icon">✓</span>
            <div>
                <strong>Estado: Operacional</strong><br>
                <small>Versión 1.0.0 | PHP <?php echo PHP_VERSION; ?> | MySQL</small>
            </div>
        </div>
        
        <div class="endpoints">
            <h2>📡 Endpoints Disponibles</h2>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="endpoint-path">/controllers/AuthController.php?action=login</span>
            </div>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="endpoint-path">/controllers/AuthController.php?action=register</span>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="endpoint-path">/controllers/AuthController.php?action=check</span>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="endpoint-path">/controllers/VacanteController.php?action=listar</span>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="endpoint-path">/controllers/EstudianteController.php?action=perfil</span>
            </div>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="endpoint-path">/controllers/EstudianteController.php?action=postular</span>
            </div>
        </div>
        
        <div class="info-box">
            <h3>🔒 Características de Seguridad</h3>
            <ul>
                <li>Contraseñas encriptadas con BCrypt</li>
                <li>Protección contra SQL Injection</li>
                <li>Sesiones seguras con timeout</li>
                <li>Validación de inputs</li>
                <li>Log de auditoría completo</li>
                <li>Control de acceso por roles</li>
            </ul>
        </div>
        
        <div class="info-box" style="background: #fef3c7; border-color: #f59e0b;">
            <h3>📚 Documentación</h3>
            <ul style="color: #92400e;">
                <li style="color: #92400e;">Ver archivo <strong>API_DOCUMENTATION.md</strong> para detalles completos</li>
                <li style="color: #92400e;">Consultar <strong>README.md</strong> para guía de instalación</li>
                <li style="color: #92400e;">Revisar <strong>INSTALACION.md</strong> para inicio rápido</li>
            </ul>
        </div>
        
        <div style="text-align: center;">
            <a href="../frontend/index.html" class="btn">🚀 Ir al Sistema</a>
        </div>
        
        <div class="footer">
            <p><strong>Sistema de Gestión de Prácticas Empresariales</strong></p>
            <p>Desarrollado con PHP, MySQL y JavaScript</p>
            <p style="margin-top: 10px; font-size: 0.9rem;">
                Base URL: <code>http://localhost/sistema-practicas/backend</code>
            </p>
        </div>
    </div>
</body>
</html>
