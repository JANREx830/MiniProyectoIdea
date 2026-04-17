<section id="asistencia" class="view">
    <h2>Registro de Acceso</h2>
    
    <div id="digital-clock" style="text-align: center; margin-bottom: 30px; background: var(--superficie); padding: 20px; border-radius: 15px; border-bottom: 4px solid var(--primario); max-width: 400px; margin-left: auto; margin-right: auto;">
        <div id="clock-time" style="font-size: 3.5rem; font-weight: 900; color: var(--primario); font-variant-numeric: tabular-nums; letter-spacing: 2px; line-height: 1;">00:00:00</div>
        <div id="clock-date" style="font-size: 1.1rem; color: var(--neutro); font-weight: 600; text-transform: uppercase; margin-top: 5px;">Cargando fecha...</div>
    </div>

    <div class="form-group" style="max-width: 400px; margin: 0 auto 30px;">
        <label>Seleccione su nombre</label>
        <select id="user-select"></select>
    </div>
    <div style="display: flex; justify-content: center; gap: 30px;">
        <div class="btn-icon" onclick="registrar('Entrada')">
            <i class="bi bi-box-arrow-in-right" style="font-size: 4rem; color: var(--primario);"></i>
            <span style="font-weight: 800; font-size: 16px; margin-top: 10px;">ENTRADA</span>
        </div>
        <div class="btn-icon" onclick="registrar('Salida')">
            <i class="bi bi-box-arrow-right" style="font-size: 4rem; color: var(--primario);"></i>
            <span style="font-weight: 800; font-size: 16px; margin-top: 10px;">SALIDA</span>
        </div>
    </div>
</section>
