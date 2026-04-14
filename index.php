<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro - Poder Judicial de Tlaxcala</title>
    <link rel="icon" href="assets/logo.png" type="image/png">
    <style>
        :root {
            --primario: #7A1E2C;    
            --secundario: #2F2F2F;  
            --neutro: #707070;    
            --superficie: #F5F5F5; 
            --fondo: #FFFFFF;      
            --error: #C62828;      
            --advertencia: #E67E22; 
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            color: var(--secundario);
            background-color: var(--fondo);
        }

        h1, h2, h3 {
            font-family: 'Arial Black', Arial, sans-serif;
            color: var(--primario);
            font-size: 22px;
        }

        /* NAVEGACIÓN Y CABECERA */
        header {
            padding: 15px 40px;
            border-bottom: 2px solid var(--superficie);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav {
            background-color: var(--primario);
            display: flex;
            justify-content: center;
        }

        nav button {
            background: none;
            border: none;
            color: white;
            padding: 15px 25px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        nav button.active {
            background-color: var(--fondo);
            color: var(--primario);
        }

        /* CONTENEDORES DE VISTA */
        .view {
            display: none;
            padding: 40px;
            max-width: 900px;
            margin: auto;
            animation: fadeIn 0.3s;
        }

        .view.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* BOTONES CON ICONOGRAFÍA */
        .btn-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-radius: 15px;
            border: 2px solid var(--superficie);
            cursor: pointer;
            transition: 0.2s;
            width: 180px;
            background: var(--fondo);
        }

        .btn-icon:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .btn-icon img { width: 80px; height: 80px; margin-bottom: 10px; }

        /* TABLAS CRUD */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th { background: var(--superficie); padding: 12px; text-align: left; border-bottom: 2px solid var(--primario); }
        td { padding: 12px; border-bottom: 1px solid var(--superficie); }

        .action-icon { width: 24px; height: 24px; cursor: pointer; margin: 0 5px; }

        /* FORMULARIOS */
        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; font-size: 12px; color: var(--neutro); margin-bottom: 5px; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--neutro);
            border-radius: 8px;
            font-family: Arial;
        }

        .btn-main {
            background: var(--primario);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-family: 'Arial Black';
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <div style="display: flex; align-items: center; gap: 15px;">
        <img src="assets/logo.png" alt="Escudo PJ" style="height: 50px;">
        <div>
            <div style="font-family: 'Arial Black'; font-size: 18px; color: var(--primario);">PODER JUDICIAL</div>
            <div style="font-size: 12px; color: var(--neutro);">ESTADO DE TLAXCALA</div>
        </div>
    </div>
    <div id="admin-session-zone" style="text-align: right; display: none;">
        <span id="admin-name" style="font-size: 12px; font-weight: bold; margin-right: 15px;"></span>
        <button onclick="logout()" style="background: var(--superficie); border: 1px solid var(--neutro); padding: 5px 15px; border-radius: 15px; cursor: pointer; font-size: 12px;">
            CERRAR SESIÓN
        </button>
    </div>
</header>

<nav id="main-nav">
    <button onclick="showView('asistencia')" class="active">Marcar Asistencia</button>
    <button onclick="showView('historial')">Historial</button>
    <button onclick="showView('reportes')">Reportes</button>
    <button onclick="showView('config')">Configuración</button>
</nav>

<section id="login-view" class="view active" style="max-width: 400px; margin-top: 80px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="margin-bottom: 10px;">Acceso Administrativo</h2>
        <p style="font-size: 14px; color: var(--neutro);">Ingrese sus credenciales para gestionar el sistema.</p>
    </div>
    <div style="background: var(--superficie); padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <div class="form-group">
            <label>Usuario</label>
            <input type="text" id="login-user" placeholder="Nombre de usuario">
        </div>
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" id="login-pass" placeholder="••••••••">
        </div>
        <button class="btn-main" onclick="login()" style="width: 100%; margin-top: 15px;">ENTRAR</button>
        <div id="login-error" style="color: var(--error); font-size: 12px; margin-top: 15px; text-align: center; display: none;"></div>
    </div>
</section>

<section id="asistencia" class="view">
    <h2>Registro de Acceso</h2>
    <div class="form-group" style="max-width: 400px; margin: 0 auto 30px;">
        <label>Seleccione su nombre</label>
        <select id="user-select"></select>
    </div>
    <div style="display: flex; justify-content: center; gap: 30px;">
        <div class="btn-icon" onclick="registrar('Entrada')">
            <img src="assets/entrada.png" alt="Icono Entrada">
            <span>ENTRADA</span>
        </div>
        <div class="btn-icon" onclick="registrar('Salida')">
            <img src="assets/salida.png" alt="Icono Salida">
            <span>SALIDA</span>
        </div>
    </div>
</section>

<section id="historial" class="view">
    <h2>Historial General</h2>
    <table>
        <thead>
            <tr><th>Nombre</th><th>Cargo</th><th>Evento</th><th>Fecha/Hora</th></tr>
        </thead>
        <tbody id="log-table-body"></tbody>
    </table>
</section>

<section id="reportes" class="view">
    <h2>Reporte de Actividad</h2>
    <div id="stats-summary" style="display: flex; gap: 20px; margin-bottom: 30px;"></div>
    <canvas id="reportChart" style="width:100%; max-height:300px; background: #f9f9f9; border-radius: 10px;"></canvas>
</section>

<section id="config" class="view">
    <h2>Gestión de Personal</h2>
    <div style="background: var(--superficie); padding: 25px; border-radius: 15px; margin-bottom: 30px;">
        <h3>Añadir Nuevo Usuario</h3>
        <div style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group" style="flex: 2;">
                <label>Nombre Completo</label>
                <input type="text" id="new-name" placeholder="Ej. Juan Pérez">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Cargo</label>
                <select id="new-role">
                    <option value="Juez">Juez</option>
                    <option value="Abogado">Abogado</option>
                    <option value="Administrativo">Administrativo</option>
                    <option value="Funcionario">Funcionario Público</option>
                </select>
            </div>
            <button class="btn-main" onclick="createUser()">GUARDAR</button>
        </div>
    </div>

    <h3>Usuarios Registrados</h3>
    <table>
        <thead>
            <tr><th>Nombre</th><th>Cargo</th><th>Acciones</th></tr>
        </thead>
        <tbody id="user-table-body"></tbody>
    </table>
</section>

<script>
    // NAVEGACIÓN
    function showView(viewId) {
        document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
        document.getElementById(viewId).classList.add('active');
        
        document.querySelectorAll('nav button').forEach(b => {
            b.classList.remove('active');
            if(b.innerText.toLowerCase().includes(viewId.substring(0,3))) b.classList.add('active');
        });
        
        // Refrescar datos al cambiar de vista
        if(viewId === 'historial' || viewId === 'reportes') cargarRegistros();
        if(viewId === 'config' || viewId === 'asistencia') cargarUsuarios();
    }

    // --- CONEXIÓN CON PHP (FETCH API) ---

    // 1. Cargar Usuarios desde la BD
    async function cargarUsuarios() {
        const respuesta = await fetch('api_usuarios.php');
        const usuarios = await respuesta.json();
        
        // Llenar Selector de Asistencia
        document.getElementById('user-select').innerHTML = usuarios.map(u => 
            `<option value="${u.id}">${u.nombre_completo} (${u.cargo})</option>`
        ).join('');

        // Llenar Tabla de Configuración (CRUD)
        document.getElementById('user-table-body').innerHTML = usuarios.map(u => `
            <tr>
                <td>${u.nombre_completo}</td>
                <td>${u.cargo}</td>
                <td>
                    <img src="assets/borrar.png" class="action-icon" title="Eliminar" onclick="deleteUser(${u.id})">
                </td>
            </tr>
        `).join('');
    }

    // 2. Crear Nuevo Usuario en la BD
    async function createUser() {
        const nombre = document.getElementById('new-name').value;
        const cargo = document.getElementById('new-role').value;
        if(!nombre) return alert("Ingrese un nombre");
        
        await fetch('api_usuarios.php', {
            method: 'POST',
            body: JSON.stringify({ nombre_completo: nombre, cargo: cargo }),
            headers: { 'Content-Type': 'application/json' }
        });
        
        document.getElementById('new-name').value = '';
        cargarUsuarios(); // Recargar tabla
        alert("Usuario añadido correctamente");
    }

    // 3. Eliminar Usuario de la BD
    async function deleteUser(id) {
        if(confirm("¿Eliminar este usuario? Sus registros de asistencia también se borrarán.")) {
            await fetch('api_usuarios.php', {
                method: 'DELETE',
                body: JSON.stringify({ id: id }),
                headers: { 'Content-Type': 'application/json' }
            });
            cargarUsuarios(); // Recargar tabla
        }
    }

    // 4. Registrar Entrada o Salida en la BD
   async function registrar(tipo) {
    const userId = document.getElementById('user-select').value;
    if(!userId) return alert("Seleccione un usuario primero");

    try {
        await fetch('api_registros.php', {
            method: 'POST',
            body: JSON.stringify({ usuario_id: userId, tipo_evento: tipo }),
            headers: { 'Content-Type': 'application/json' }
        });
        
        alert(`✅ Registro de ${tipo} guardado con éxito.`);
        
        cargarRegistros(); 
        
    } catch (error) {
        alert("Hubo un error al guardar el registro.");
        console.error(error);
    }
}

    // 5. Cargar Historial y Reportes desde la BD
    async function cargarRegistros() {
        const respuesta = await fetch('api_registros.php');
        const logs = await respuesta.json();

        // Llenar Tabla de Historial
        document.getElementById('log-table-body').innerHTML = logs.map(l => `
            <tr>
                <td>${l.nombre_completo}</td>
                <td>${l.cargo}</td>
                <td style="color:${l.tipo_evento === 'Entrada' ? '#7A1E2C' : '#707070'}"><strong>${l.tipo_evento}</strong></td>
                <td>${l.fecha_hora}</td>
            </tr>
        `).join('');

        // Generar Reporte Visual Sencillo
        const conteo = {};
        logs.forEach(l => {
            if(l.tipo_evento === 'Entrada') {
                conteo[l.cargo] = (conteo[l.cargo] || 0) + 1;
            }
        });
        
        document.getElementById('stats-summary').innerHTML = Object.entries(conteo).map(([cargo, cantidad]) => `
            <div style="background:var(--primario); color:white; padding:15px; border-radius:10px; flex:1; text-align:center;">
                <div style="font-size:12px; opacity:0.8;">Entradas de ${cargo}s</div>
                <div style="font-size:24px; font-family:'Arial Black';">${cantidad}</div>
            </div>
        `).join('') || "No hay entradas registradas.";
    }

    // Función para iniciar sesión
async function login() {
    const user = document.getElementById('login-user').value;
    const pass = document.getElementById('login-pass').value;
    const errorDiv = document.getElementById('login-error');

    const respuesta = await fetch('api_login.php', {
        method: 'POST',
        body: JSON.stringify({ accion: 'login', usuario: user, password: pass }),
        headers: { 'Content-Type': 'application/json' }
    });
    
    const resultado = await respuesta.json();

    if (resultado.status === 'success') {
        document.getElementById('login-view').classList.remove('active');
        document.getElementById('admin-session-zone').style.display = 'block';
        document.getElementById('admin-name').innerText = resultado.nombre;
        document.getElementById('main-nav').style.display = 'flex';
        showView('asistencia'); // Ir a la pantalla principal
    } else {
        errorDiv.innerText = resultado.message;
        errorDiv.style.display = 'block';
    }
}

// Función para cerrar sesión
async function logout() {
    await fetch('api_login.php', {
        method: 'POST',
        body: JSON.stringify({ accion: 'logout' }),
        headers: { 'Content-Type': 'application/json' }
    });
    
    // Resetear interfaz
    document.getElementById('admin-session-zone').style.display = 'none';
    document.getElementById('main-nav').style.display = 'none';
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById('login-view').classList.add('active');
    
    // Limpiar campos
    document.getElementById('login-user').value = '';
    document.getElementById('login-pass').value = '';
}

// Ocultar navegación al inicio hasta que haya login
document.getElementById('main-nav').style.display = 'none';

    cargarUsuarios();
    cargarRegistros();
</script>
</body>
</html>