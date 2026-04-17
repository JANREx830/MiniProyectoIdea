<section id="perfil" class="view">
    <div style="max-width: 600px; margin: auto;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="font-size: 28px; margin-bottom: 10px;">Mi Perfil de Administrador</h2>
            <p style="color: var(--neutro); font-size: 15px;">Aquí puede editar su información personal.</p>
        </div>

        <div style="background: var(--superficie); padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <input type="hidden" id="perfil-id">
            
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" id="perfil-nombre" placeholder="Su nombre completo">
            </div>
            <div class="form-group">
                <label>Usuario (no se puede cambiar)</label>
                <input type="text" id="perfil-usuario" placeholder="Nombre de usuario" disabled>
            </div>
            <div class="form-group">
                <label>Nueva Contraseña (dejar en blanco para no cambiar)</label>
                <input type="password" id="perfil-password" placeholder="••••••••">
            </div>

            <button class="btn-main" onclick="actualizarPerfil()" style="width: 100%; margin-top: 25px; padding: 14px; font-size: 15px;">GUARDAR CAMBIOS</button>
        </div>
    </div>
</section>