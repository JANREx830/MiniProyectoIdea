<?php session_start(); ?>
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

<?php require_once __DIR__ . '/Components/header.php'; ?>
<?php require_once __DIR__ . '/Components/nav.php'; ?>

<section id="login-view" class="view">
    <div style="max-width: 420px; margin: 60px auto; background: var(--fondo); padding: 50px 40px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); border-top: 6px solid var(--primario); text-align: center;">
        <img src="/proyectoAlcantara/Public/assets/logo.png" alt="Logo" style="height: 90px; margin-bottom: 20px;">
        <h2 style="font-size: 26px; margin: 0 0 10px; color: var(--primario);">Acceso al Sistema</h2>
        <p style="color: var(--neutro); font-size: 15px; margin-bottom: 35px;">Ingrese sus credenciales para continuar</p>
        
        <div class="form-group" style="text-align: left; margin-bottom: 20px;">
            <label style="font-weight: 600; color: var(--secundario);">Usuario</label>
            <input type="text" id="login-user" placeholder="Ej. admin" style="padding: 14px; font-size: 15px; background: var(--superficie); border: 1px solid transparent; transition: 0.3s;" onfocus="this.style.borderColor='var(--primario)'" onblur="this.style.borderColor='transparent'" onkeypress="if(event.key === 'Enter') iniciarSesion()">
        </div>
        <div class="form-group" style="text-align: left; margin-bottom: 30px;">
            <label style="font-weight: 600; color: var(--secundario);">Contraseña</label>
            <input type="password" id="login-pass" placeholder="••••••••" style="padding: 14px; font-size: 15px; background: var(--superficie); border: 1px solid transparent; transition: 0.3s;" onfocus="this.style.borderColor='var(--primario)'" onblur="this.style.borderColor='transparent'" onkeypress="if(event.key === 'Enter') iniciarSesion()">
        </div>
        
        <button type="button" class="btn-main" onclick="iniciarSesion()" style="width: 100%; padding: 16px; font-size: 16px; text-transform: uppercase; letter-spacing: 1px; border-radius: 8px;">INICIAR SESIÓN</button>
    </div>
</section>

<?php require_once __DIR__ . '/asisitencia/asistencia.php'; ?>
<?php require_once __DIR__ . '/historial/historial.php'; ?>
<?php require_once __DIR__ . '/reportes/reportes.php'; ?>
<?php require_once __DIR__ . '/gestionpersonal/config.php'; ?>
<?php require_once __DIR__ . '/perfil/perfil.php'; ?>

<?php require_once __DIR__ . '/Components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../js/main.js?v=2"></script>
<script>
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
            document.getElementById('login-view').classList.add('active');
        }
    });
</script>
</body>
</html>
