<section id="historial" class="view">
    <h2>Historial General</h2>

    <div style="display: flex; gap: 15px; margin-bottom: 20px; background: var(--superficie); padding: 15px; border-radius: 12px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
            <label>Buscar (Nombre o Cargo)</label>
            <input type="text" id="filtro-historial-texto" placeholder="Buscar por nombre o cargo..." onkeyup="filtrarHistorial()">
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 150px;">
            <label>Tipo de Evento</label>
            <select id="filtro-historial-tipo" onchange="filtrarHistorial()">
                <option value="">Todos</option>
                <option value="Entrada">Entrada</option>
                <option value="Salida">Salida</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Fecha Inicio</label>
            <input type="date" id="filtro-historial-inicio" onchange="filtrarHistorial()">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Fecha Fin</label>
            <input type="date" id="filtro-historial-fin" onchange="filtrarHistorial()">
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn-secondary" onclick="limpiarFiltrosHistorial()" style="margin: 0; padding: 10px 20px;">Limpiar Filtros</button>
        </div>
    </div>

    <table>
        <thead>
            <tr><th>Nombre</th><th>Cargo</th><th>Evento</th><th>Fecha/Hora</th></tr>
        </thead>
        <tbody id="log-table-body"></tbody>
    </table>
</section>
