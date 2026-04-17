let usuariosGlobales = [];
let logsGlobales = [];
let chartRegistros = null;
let chartCargos = null;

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
async function showView(viewId) {
    if(viewId !== 'config') toggleAddForm(false);
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById(viewId).classList.add('active');
    document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
    const targetButton = document.querySelector(`nav button[onclick="showView('${viewId}')"]`);
    if (targetButton) targetButton.classList.add('active');
    
    if (viewId === 'reportes') {
        await cargarUsuarios();
        await cargarRegistros();
    } else if (viewId === 'historial') {
        await cargarRegistros();
    } else if (viewId === 'config' || viewId === 'asistencia') {
        await cargarUsuarios();
    } else if (viewId === 'perfil') {
        await cargarDatosPerfil();
    }
}

async function cargarUsuarios() {
    try {
        const respuesta = await fetch('../index.php?route=api/usuarios');
        usuariosGlobales = await respuesta.json();
        document.getElementById('user-select').innerHTML = usuariosGlobales.map(u => 
            `<option value="${u.id}">${u.nombre_completo} (${u.cargo})</option>`
        ).join('');
        document.getElementById('user-table-body').innerHTML = usuariosGlobales.map(u => `
            <tr>
                <td>${u.nombre_completo}</td>
                <td>${u.cargo}</td>
                <td>
                    <i class="bi bi-pencil-square action-icon" title="Editar" onclick="editUserMode(${u.id})" style="font-size: 1.2rem; color: var(--primario);"></i>
                    <i class="bi bi-trash-fill action-icon" title="Eliminar" onclick="deleteUser(${u.id}, '${u.nombre_completo}')" style="font-size: 1.2rem; color: var(--error);"></i>
                </td>
            </tr>
        `).join('');
    } catch (error) { console.error(error); }
}

async function createUser() {
    const nombre = document.getElementById('new-name').value.trim();
    const cargo = document.getElementById('new-role').value;
    if(!nombre) return Swal.fire({icon: 'warning', title: 'Oops...', text: 'Por favor, ingrese un nombre.'});
    await fetch('../index.php?route=api/usuarios', {
        method: 'POST',
        body: JSON.stringify({ nombre_completo: nombre, cargo: cargo }),
        headers: { 'Content-Type': 'application/json' }
    });
    toggleAddForm(false);
    cargarUsuarios();
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Usuario añadido',
        showConfirmButton: false,
        timer: 2000
    });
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
    await fetch('../index.php?route=api/usuarios', {
        method: 'PUT',
        body: JSON.stringify({ id: id, nombre_completo: nombre, cargo: cargo }),
        headers: { 'Content-Type': 'application/json' }
    });
    toggleAddForm(false);
    cargarUsuarios();
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Usuario actualizado',
        showConfirmButton: false,
        timer: 2000
    });
}

async function deleteUser(id, nombre) {
    Swal.fire({
        title: `¿Eliminar a ${nombre}?`,
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'var(--primario)',
        cancelButtonColor: 'var(--neutro)',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            await fetch('../index.php?route=api/usuarios', {
                method: 'DELETE',
                body: JSON.stringify({ id: id }),
                headers: { 'Content-Type': 'application/json' }
            });
            cargarUsuarios();
            Swal.fire('¡Eliminado!', 'El usuario ha sido eliminado.', 'success');
        }
    });
}

async function registrar(tipo) {
    const userId = document.getElementById('user-select').value;
    await fetch('../index.php?route=api/registros', {
        method: 'POST',
        body: JSON.stringify({ usuario_id: userId, tipo_evento: tipo }),
        headers: { 'Content-Type': 'application/json' }
    });
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: `Registro de ${tipo} exitoso`,
        showConfirmButton: false,
        timer: 2000
    });
}

async function cargarRegistros() {
    const respuesta = await fetch('../index.php?route=api/registros');
    logsGlobales = await respuesta.json();
    
    if (document.getElementById('historial').classList.contains('active')) {
        filtrarHistorial(); // En lugar de renderizar directamente, pasamos por el filtro actual
    }
    
    if (document.getElementById('reportes').classList.contains('active')) {
        generarReportes(logsGlobales);
    }
}

function renderHistorial(logs) {
    document.getElementById('log-table-body').innerHTML = logs.map(l => `
        <tr>
            <td>${l.nombre_completo}</td>
            <td>${l.cargo}</td>
            <td><strong>${l.tipo_evento}</strong></td>
            <td>${l.fecha_hora}</td>
        </tr>
    `).join('');
}

function filtrarHistorial() {
    const texto = (document.getElementById('filtro-historial-texto')?.value || '').toLowerCase();
    const fechaInicio = document.getElementById('filtro-historial-inicio')?.value;
    const fechaFin = document.getElementById('filtro-historial-fin')?.value;
    const tipoEvento = document.getElementById('filtro-historial-tipo')?.value;

    const logsFiltrados = logsGlobales.filter(log => {
        const coincideTexto = log.nombre_completo.toLowerCase().includes(texto) || log.cargo.toLowerCase().includes(texto);
        const fechaLog = log.fecha_hora.split(' ')[0]; // Extraer "YYYY-MM-DD" de "YYYY-MM-DD HH:MM:SS"
        
        let coincideFecha = true;
        if (fechaInicio && fechaFin) coincideFecha = fechaLog >= fechaInicio && fechaLog <= fechaFin;
        else if (fechaInicio) coincideFecha = fechaLog >= fechaInicio;
        else if (fechaFin) coincideFecha = fechaLog <= fechaFin;

        const coincideTipo = !tipoEvento || log.tipo_evento === tipoEvento;

        return coincideTexto && coincideFecha && coincideTipo; // Debe cumplir todas las condiciones
    });
    renderHistorial(logsFiltrados);
}

function limpiarFiltrosHistorial() {
    if (document.getElementById('filtro-historial-texto')) document.getElementById('filtro-historial-texto').value = '';
    if (document.getElementById('filtro-historial-tipo')) document.getElementById('filtro-historial-tipo').value = '';
    if (document.getElementById('filtro-historial-inicio')) document.getElementById('filtro-historial-inicio').value = '';
    if (document.getElementById('filtro-historial-fin')) document.getElementById('filtro-historial-fin').value = '';
    renderHistorial(logsGlobales); // Restaurar a los datos originales
}

function generarReportes(logs) {
    const statsContainer = document.getElementById('stats-summary');
    const totalUsuarios = usuariosGlobales.length;
    const totalRegistros = logs.length;
    const conteo_cargos = usuariosGlobales.reduce((acc, user) => {
        acc[user.cargo] = (acc[user.cargo] || 0) + 1;
        return acc;
    }, {});
    const cargoMasComun = Object.keys(conteo_cargos).length > 0 ? Object.keys(conteo_cargos).reduce((a, b) => conteo_cargos[a] > conteo_cargos[b] ? a : b) : 'N/A';

    statsContainer.innerHTML = `
        <div class="stat-card" style="background: var(--superficie); padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center;">
            <h4 style="margin: 0; color: var(--neutro); font-size: 14px;">Total de Usuarios</h4>
            <p style="font-size: 36px; color: var(--primario); font-weight: 700; margin: 10px 0;">${totalUsuarios}</p>
        </div>
        <div class="stat-card" style="background: var(--superficie); padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center;">
            <h4 style="margin: 0; color: var(--neutro); font-size: 14px;">Registros (Periodo)</h4>
            <p style="font-size: 36px; color: var(--primario); font-weight: 700; margin: 10px 0;">${totalRegistros}</p>
        </div>
        <div class="stat-card" style="background: var(--superficie); padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center;">
            <h4 style="margin: 0; color: var(--neutro); font-size: 14px;">Cargo Más Común</h4>
            <p style="font-size: 24px; color: var(--primario); font-weight: 700; margin: 18px 0;">${cargoMasComun}</p>
        </div>
    `;

    const registrosPorDia = logs.reduce((acc, log) => {
        const fecha = log.fecha_hora.split(' ')[0];
        acc[fecha] = (acc[fecha] || 0) + 1;
        return acc;
    }, {});

    const ctxRegistros = document.getElementById('registrosPorDiaChart').getContext('2d');
    if (chartRegistros) chartRegistros.destroy();
    chartRegistros = new Chart(ctxRegistros, {
        type: 'bar',
        data: {
            labels: Object.keys(registrosPorDia).sort(),
            datasets: [{
                label: 'Nº de Registros',
                data: Object.values(registrosPorDia),
                backgroundColor: 'rgba(96, 18, 31, 0.7)',
                borderColor: 'rgba(96, 18, 31, 1)',
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });

    const ctxCargos = document.getElementById('distribucionPorCargoChart').getContext('2d');
    if (chartCargos) chartCargos.destroy();
    chartCargos = new Chart(ctxCargos, {
        type: 'pie',
        data: {
            labels: Object.keys(conteo_cargos),
            datasets: [{
                label: 'Distribución de Personal',
                data: Object.values(conteo_cargos),
                backgroundColor: ['rgba(96, 18, 31, 0.8)','rgba(188, 149, 91, 0.8)','rgba(51, 51, 51, 0.8)','rgba(136, 136, 136, 0.8)'],
                hoverOffset: 4
            }]
        }
    });
}

function aplicarFiltroReportes() {
    const fechaInicio = document.getElementById('filtro-fecha-inicio').value;
    const fechaFin = document.getElementById('filtro-fecha-fin').value;
    const logsFiltrados = logsGlobales.filter(log => {
        const fechaLog = log.fecha_hora.split(' ')[0];
        if (fechaInicio && fechaFin) return fechaLog >= fechaInicio && fechaLog <= fechaFin;
        else if (fechaInicio) return fechaLog >= fechaInicio;
        else if (fechaFin) return fechaLog <= fechaFin;
        return true;
    });
    generarReportes(logsFiltrados);
}

function limpiarFiltroReportes() {
    document.getElementById('filtro-fecha-inicio').value = '';
    document.getElementById('filtro-fecha-fin').value = '';
    generarReportes(logsGlobales);
}

async function cargarDatosPerfil() {
    try {
        const respuesta = await fetch('../index.php?route=api/perfil');
        if (!respuesta.ok) throw new Error('No se pudo cargar el perfil.');
        const admin = await respuesta.json();
        document.getElementById('perfil-id').value = admin.id;
        document.getElementById('perfil-nombre').value = admin.nombre_completo;
        document.getElementById('perfil-usuario').value = admin.usuario;
        document.getElementById('perfil-password').value = '';
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error de Conexión', text: 'No se pudieron cargar los datos del perfil.'});
    }
}

async function actualizarPerfil() {
    const id = document.getElementById('perfil-id').value;
    const nombre = document.getElementById('perfil-nombre').value.trim();
    const password = document.getElementById('perfil-password').value;
    if (!nombre) return Swal.fire({ icon: 'warning', title: 'Campo Requerido', text: 'El nombre completo no puede estar vacío.' });
    const datos = { id: id, nombre_completo: nombre };
    if (password) datos.password = password;
    try {
        const respuesta = await fetch('../index.php?route=api/perfil', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        const resultado = await respuesta.json();
        if (resultado.status === 'success') {
            Swal.fire({ icon: 'success', title: '¡Éxito!', text: 'Su perfil ha sido actualizado correctamente.' });
            document.getElementById('admin-name').innerText = nombre;
            showView('asistencia');
        } else { throw new Error(resultado.message || 'Error desconocido al actualizar.'); }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error al Actualizar', text: error.message });
    }
}

async function iniciarSesion() {
    const user = document.getElementById('login-user').value.trim();
    const pass = document.getElementById('login-pass').value;

    if (!user || !pass) {
        return Swal.fire({ icon: 'warning', title: 'Campos Vacíos', text: 'Por favor, ingrese su usuario y contraseña.' });
    }

    try {
        const resp = await fetch('../index.php?route=api/login', {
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
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Bienvenido ' + res.nombre, showConfirmButton: false, timer: 2000 });
        } else {
            Swal.fire({ icon: 'error', title: 'Acceso Denegado', text: res.message });
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error de Conexión', text: 'No se pudo conectar con el servidor.' });
        console.error(error);
    }
}

async function logout() {
    await fetch('../index.php?route=api/login', {
        method: 'POST',
        body: JSON.stringify({ accion: 'logout' }),
        headers: { 'Content-Type': 'application/json' }
    });
    location.reload();
}

// --- RELOJ DIGITAL ---
function iniciarReloj() {
    const timeElement = document.getElementById('clock-time');
    const dateElement = document.getElementById('clock-date');
    
    if (!timeElement || !dateElement) return;

    function actualizar() {
        const ahora = new Date();
        
        const horas = String(ahora.getHours()).padStart(2, '0');
        const minutos = String(ahora.getMinutes()).padStart(2, '0');
        const segundos = String(ahora.getSeconds()).padStart(2, '0');
        timeElement.textContent = `${horas}:${minutos}:${segundos}`;
        
        const opcionesFecha = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = ahora.toLocaleDateString('es-MX', opcionesFecha);
    }
    
    actualizar(); // Ejecutar inmediatamente sin esperar el primer segundo
    setInterval(actualizar, 1000); // Actualizar cada 1 segundo
}

document.addEventListener('DOMContentLoaded', iniciarReloj);
