<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro - Poder Judicial de Tlaxcala</title>
    <link rel="icon" href="/proyectoAlcantara/Public/assets/logo.png" type="image/png">
    <link rel="stylesheet" href="/proyectoAlcantara/Public/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<header>
    <div style="display: flex; align-items: center; gap: 15px;">
        <img src="/proyectoAlcantara/Public/assets/logo.png" alt="Escudo PJ" style="height: 50px;">
        <div>
            <div style="font-family: 'Arial Black'; font-size: 18px; color: var(--primario);">PODER JUDICIAL</div>
            <div style="font-size: 12px; color: var(--neutro);">ESTADO DE TLAXCALA</div>
        </div>
    </div>
    <div id="admin-session-zone" style="text-align: right; display: none;">
        <span id="admin-name" style="font-size: 14px; font-weight: 600; color: var(--primario);"></span>
    </div>
</header>

<nav id="main-nav" style="display: none;">
    <button onclick="showView('asistencia')" class="active">Marcar Asistencia</button>
    <button onclick="showView('historial')">Historial</button>
    <button onclick="showView('reportes')">Reportes</button>
    <button onclick="showView('config')">Configuración</button>
    <button onclick="showView('perfil')"><i class="bi bi-person-fill" style="margin-right: 8px;"></i>Perfil</button>
    <a href="#" onclick="logout(); return false;" class="nav-logout-link"><i class="bi bi-box-arrow-right"></i> <span>Cerrar Sesión</span></a>
</nav>

<?php require_once __DIR__ . '/login.php'; ?>
<?php require_once __DIR__ . '/asistencia.php'; ?>
<?php require_once __DIR__ . '/historial.php'; ?>
<?php require_once __DIR__ . '/reportes.php'; ?>
<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/perfil.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="/proyectoAlcantara/Public/js/main.js"></script>
<script>
    // Lógica para redirigir correctamente al login o a la app según la sesión
    document.addEventListener("DOMContentLoaded", () => {
        const isLoggedIn = <?php echo isset($_SESSION['admin_id']) ? 'true' : 'false'; ?>;
        
        if (isLoggedIn) {
            document.getElementById('admin-session-zone').style.display = 'block';
            document.getElementById('admin-name').innerText = "<?php echo $_SESSION['admin_nombre'] ?? ''; ?>";
            document.getElementById('main-nav').style.display = 'flex';
            showView('asistencia');
        } else {
            document.getElementById('main-nav').style.display = 'none';
            document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
            const loginView = document.getElementById('login-view');
            if (loginView) loginView.classList.add('active');
        }
    });
</script>
</body>
</html>
