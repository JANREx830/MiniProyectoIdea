<section id="config" class="view">
    <h2>Gestión de Personal</h2>
    
    <div id="config-toolbar" style="display: flex; justify-content: space-between; align-items: center; background: var(--superficie); padding: 20px; border-radius: 15px; margin-bottom: 30px;">
        <div style="flex: 1; max-width: 400px; position: relative; display: flex; align-items: center;">
            <i class="bi bi-search" style="position: absolute; left: 20px; font-size: 1.2rem; color: var(--neutro); pointer-events: none;"></i>
            
            <input type="text" id="user-search" placeholder="Buscar por nombre..." onkeyup="filterUsers()" 
                   style="padding: 12px 12px 12px 50px; border-radius: 25px; border: 1px solid var(--neutro); width: 100%; box-sizing: border-box;">
        </div>
        
        <div onclick="toggleAddForm(true)" style="cursor: pointer; transition: 0.2s; display: flex; align-items: center; justify-content: center; background: var(--fondo); width: 55px; height: 55px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.1);" title="Añadir Nuevo Usuario" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
            <i class="bi bi-person-plus-fill" style="font-size: 1.8rem; color: var(--primario);"></i>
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
