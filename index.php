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

        .view {
            display: none;
            padding: 40px;
            max-width: 900px;
            margin: auto;
            animation: fadeIn 0.3s;
        }

        .view.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th { background: var(--superficie); padding: 12px; text-align: left; border-bottom: 2px solid var(--primario); }
        td { padding: 12px; border-bottom: 1px solid var(--superficie); vertical-align: middle; }

        .action-icon { width: 20px; height: 20px; cursor: pointer; margin: 0 5px; opacity: 0.7; transition: 0.2s; }
        .action-icon:hover { opacity: 1; transform: scale(1.1); }

        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; font-size: 12px; color: var(--neutro); margin-bottom: 5px; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--neutro);
            border-radius: 8px;
            font-family: Arial;
            box-sizing: border-box;
        }

        .btn-main {
            background: var(--primario);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-family: 'Arial Black';
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-main:hover { opacity: 0.9; }

        .btn-secondary {
            background: var(--neutro);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-family: 'Arial Black';
            cursor: pointer;
            margin-left: 10px;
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

<nav id="main-nav" style="display: none;">
    <button onclick="showView('asistencia')" class="active">Marcar Asistencia</button>
    <button onclick="showView('historial')">Historial</button>
    <button onclick="showView('reportes')">Reportes</button>
    <button onclick="showView('config')">Configuración</button>
</nav>

<section id="login-view" class="view active" style="max-width: 400px; margin-top: 80px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>Acceso Administrativo</h2>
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
            <img src="assets/entrada.png" alt="Entrada">
        </div>
        <div class="btn-icon" onclick="registrar('Salida')">
            <img src="assets/salida.png" alt="Salida">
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
</section>

<section id="config" class="view">
    <h2>Gestión de Personal</h2>
    
    <div id="config-toolbar" style="display: flex; justify-content: space-between; align-items: center; background: var(--superficie); padding: 20px; border-radius: 15px; margin-bottom: 30px;">
        <div style="flex: 1; max-width: 400px; position: relative; display: flex; align-items: center;">
            <img src="assets/busqueda_usuario.png" alt="Buscar" style="position: absolute; left: 15px; width: 25px; height: 25px; pointer-events: none;">
            
            <input type="text" id="user-search" placeholder="Buscar por nombre..." onkeyup="filterUsers()" 
                   style="padding: 12px 12px 12px 50px; border-radius: 25px; border: 1px solid var(--neutro); width: 100%; box-sizing: border-box;">
        </div>
        
        <div onclick="toggleAddForm(true)" style="cursor: pointer; transition: 0.2s;" title="Añadir Nuevo Usuario">
            <img src="assets/agregar_usuario.png" alt="Agregar" style="width: 60px; height: 60px;">
        </div>
    </div>

    <div id="user-form-container" style="display: none; background: var(--superficie); padding: 25px; border-radius: 15px; margin-bottom: 30px; animation: fadeIn 0.3s;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 id="form-title" style="margin: 0;">Añadir Nuevo Usuario</h3>
            <button class="btn-secondary" onclick="toggleAddForm(false)" style="margin: 0;">VOLVER</button>
        </div>
        
        <input type="hidden" id="edit-user-id">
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
                    <option value="Personal Administrativo">Personal Administrativo</option>
                    <option value="Funcionario P?blico">Funcionario Público</option>
                </select>
            </div>
            <button class="btn-main" id="btn-create" onclick="createUser()">GUARDAR</button>
            <button class="btn-main" id="btn-update" onclick="updateUser()" style="display:none;">ACTUALIZAR</button>
        </div>
    </div>

    <div id="registered-users-section">
        <h3>Usuarios Registrados</h3>
        <table>
            <thead>
                <tr><th>Nombre</th><th>Cargo</th><th>Acciones</th></tr>
            </thead>
            <tbody id="user-table-body"></tbody>
        </table>
    </div>
</section>

<script>
    let usuariosGlobales = [];

    // --- FUNCIONES DE DISEÑO ---
    function toggleAddForm(show) {
        const toolbar = document.getElementById('config-toolbar');
        const form = document.getElementById('user-form-container');
        const table = document.getElementById('registered-users-section');

        if(show) {
            toolbar.style.display = 'none';
            table.style.display = 'none';
            form.style.display = 'block';
        } else {
            cancelEdit();
            toolbar.style.display = 'flex';
            table.style.display = 'block';
            form.style.display = 'none';
        }
    }

    function filterUsers() {
        const query = document.getElementById('user-search').value.toLowerCase();
        const rows = document.querySelectorAll('#user-table-body tr');
        
        rows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            row.style.display = name.includes(query) ? '' : 'none';
        });
    }

    // --- LÓGICA DE DATOS ---
    function showView(viewId) {
        if(viewId !== 'config') toggleAddForm(false);
        document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
        document.getElementById(viewId).classList.add('active');
        document.querySelectorAll('nav button').forEach(b => {
            b.classList.remove('active');
            if(b.innerText.toLowerCase().includes(viewId.substring(0,3))) b.classList.add('active');
        });
        if(viewId === 'historial' || viewId === 'reportes') cargarRegistros();
        if(viewId === 'config' || viewId === 'asistencia') cargarUsuarios();
    }

    async function cargarUsuarios() {
        try {
            const respuesta = await fetch('api_usuarios.php');
            usuariosGlobales = await respuesta.json();
            document.getElementById('user-select').innerHTML = usuariosGlobales.map(u => 
                `<option value="${u.id}">${u.nombre_completo} (${u.cargo})</option>`
            ).join('');
            document.getElementById('user-table-body').innerHTML = usuariosGlobales.map(u => `
                <tr>
                    <td>${u.nombre_completo}</td>
                    <td>${u.cargo}</td>
                    <td>
                        <img src="assets/editar_usuario.png" class="action-icon" title="Editar" onclick="editUserMode(${u.id})">
                        <img src="assets/eliminar_usuario.png" class="action-icon" title="Eliminar" onclick="deleteUser(${u.id}, '${u.nombre_completo}')">
                    </td>
                </tr>
            `).join('');
        } catch (error) { console.error(error); }
    }

    async function createUser() {
        const nombre = document.getElementById('new-name').value.trim();
        const cargo = document.getElementById('new-role').value;
        if(!nombre) return alert("Ingrese un nombre");
        await fetch('api_usuarios.php', {
            method: 'POST',
            body: JSON.stringify({ nombre_completo: nombre, cargo: cargo }),
            headers: { 'Content-Type': 'application/json' }
        });
        toggleAddForm(false);
        cargarUsuarios();
        alert("Usuario añadido");
    }

    function editUserMode(id) {
        const u = usuariosGlobales.find(user => user.id == id);
        if(!u) return;
        toggleAddForm(true);
        document.getElementById('edit-user-id').value = u.id;
        document.getElementById('new-name').value = u.nombre_completo;
        document.getElementById('new-role').value = u.cargo;
        document.getElementById('form-title').innerText = "Editar Usuario";
        document.getElementById('btn-create').style.display = 'none';
        document.getElementById('btn-update').style.display = 'inline-block';
    }

    function cancelEdit() {
        document.getElementById('edit-user-id').value = '';
        document.getElementById('new-name').value = '';
        document.getElementById('form-title').innerText = "Añadir Nuevo Usuario";
        document.getElementById('btn-create').style.display = 'inline-block';
        document.getElementById('btn-update').style.display = 'none';
    }

    async function updateUser() {
        const id = document.getElementById('edit-user-id').value;
        const nombre = document.getElementById('new-name').value.trim();
        const cargo = document.getElementById('new-role').value;
        await fetch('api_usuarios.php', {
            method: 'PUT',
            body: JSON.stringify({ id: id, nombre_completo: nombre, cargo: cargo }),
            headers: { 'Content-Type': 'application/json' }
        });
        toggleAddForm(false);
        cargarUsuarios();
        alert("Actualizado");
    }

    async function deleteUser(id, nombre) {
        if(confirm(`¿Eliminar a ${nombre}?`)) {
            await fetch('api_usuarios.php', {
                method: 'DELETE',
                body: JSON.stringify({ id: id }),
                headers: { 'Content-Type': 'application/json' }
            });
            cargarUsuarios();
        }
    }

    async function registrar(tipo) {
        const userId = document.getElementById('user-select').value;
        await fetch('api_registros.php', {
            method: 'POST',
            body: JSON.stringify({ usuario_id: userId, tipo_evento: tipo }),
            headers: { 'Content-Type': 'application/json' }
        });
        alert(`Registro de ${tipo} exitoso`);
    }

    async function cargarRegistros() {
        const respuesta = await fetch('api_registros.php');
        const logs = await respuesta.json();
        document.getElementById('log-table-body').innerHTML = logs.map(l => `
            <tr>
                <td>${l.nombre_completo}</td>
                <td>${l.cargo}</td>
                <td><strong>${l.tipo_evento}</strong></td>
                <td>${l.fecha_hora}</td>
            </tr>
        `).join('');
    }

    async function login() {
        const user = document.getElementById('login-user').value;
        const pass = document.getElementById('login-pass').value;
        const resp = await fetch('api_login.php', {
            method: 'POST',
            body: JSON.stringify({ accion: 'login', usuario: user, password: pass }),
            headers: { 'Content-Type': 'application/json' }
        });
        const res = await resp.json();
        if (res.status === 'success') {
            document.getElementById('login-view').classList.remove('active');
            document.getElementById('admin-session-zone').style.display = 'block';
            document.getElementById('admin-name').innerText = res.nombre;
            document.getElementById('main-nav').style.display = 'flex';
            showView('asistencia');
        } else {
            document.getElementById('login-error').innerText = res.message;
            document.getElementById('login-error').style.display = 'block';
        }
    }

    async function logout() {
        await fetch('api_login.php', {
            method: 'POST',
            body: JSON.stringify({ accion: 'logout' }),
            headers: { 'Content-Type': 'application/json' }
        });
        location.reload();
    }
</script>
</body>
</html>