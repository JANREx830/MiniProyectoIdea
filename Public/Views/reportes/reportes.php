<section id="reportes" class="view">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="margin: 0;">Reportes y Estadísticas</h2>
    </div>

    <!-- Filtros de Fecha -->
    <div style="background: var(--superficie); padding: 20px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
            <label>Fecha Inicio</label>
            <input type="date" id="filtro-fecha-inicio">
        </div>
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
            <label>Fecha Fin</label>
            <input type="date" id="filtro-fecha-fin">
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn-main" onclick="aplicarFiltroReportes()" style="height: 45px; display: flex; align-items: center; gap: 8px;"><i class="bi bi-funnel-fill"></i> FILTRAR</button>
            <button class="btn-secondary" onclick="limpiarFiltroReportes()" style="height: 45px; display: flex; align-items: center; gap: 8px;"><i class="bi bi-arrow-counterclockwise"></i> LIMPIAR</button>
        </div>
    </div>

    <!-- Tarjetas de Resumen -->
    <div id="stats-summary" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <!-- Las tarjetas se generarán con JS -->
    </div>

    <!-- Gráficas -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <div class="chart-container" style="background: var(--superficie); padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; text-align: center;">Registros de Acceso por Día</h3>
            <canvas id="registrosPorDiaChart"></canvas>
        </div>
        <div class="chart-container" style="background: var(--superficie); padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; text-align: center;">Distribución de Personal por Cargo</h3>
            <canvas id="distribucionPorCargoChart"></canvas>
        </div>
    </div>
</section>
