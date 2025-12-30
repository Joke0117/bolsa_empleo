<?php

if (isset($pattern)) {
    ?>

    <link rel="stylesheet"
        href="modulos/egresados/portal_empleo/Empresas/css/empresa_candidatos_remitidos.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet"
        href="modulos/egresados/portal_empleo/componentes/notifications/css/notifications.css?<?php echo time(); ?>">
    <script
        src="modulos/egresados/portal_empleo/Empresas/js/empresa_candidatos_remitidos.js?<?php echo time(); ?>"></script>

    <input type="hidden" name="codigo_empresa_global" id="codigo_empresa_global"
        value="<?php echo $_SESSION['codigo_origen'] ?? '1'; ?>">
    <input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global"
        value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

    <div class="contenido-principal">
        <!-- Tarjetas de estadísticas -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Total Remitidos</span>
                        <span class="stat-number" id="stat_total_remitidos">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Pendientes</span>
                        <span class="stat-number" id="stat_pendientes">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Preseleccionados</span>
                        <span class="stat-number" id="stat_preseleccionados">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Con Cita Agendada</span>
                        <span class="stat-number" id="stat_con_cita">0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filtros-section">
            <div class="filtros-wrapper">
                <div class="filtro-item">
                    <label for="filtro_vacante">
                        <i class="fas fa-briefcase"></i> Vacante
                    </label>
                    <select id="filtro_vacante" class="filtro-select">
                        <option value="">Todas las vacantes</option>
                        <!-- Se llenarán dinámicamente -->
                    </select>
                </div>

                <div class="filtro-item">
                    <label for="filtro_estado">
                        <i class="fas fa-filter"></i> Estado
                    </label>
                    <select id="filtro_estado" class="filtro-select">
                        <option value="">Todos los estados</option>
                        <option value="3">Remitido</option>
                        <option value="2">Preseleccionado</option>
                        <option value="4">Con Cita Agendada</option>
                    </select>
                </div>

                <div class="filtro-item">
                    <label for="filtro_buscar">
                        <i class="fas fa-search"></i> Buscar
                    </label>
                    <input type="text" id="filtro_buscar" class="filtro-input" placeholder="Nombre del candidato...">
                </div>

                <div class="filtro-item">
                    <button id="btn_aplicar_filtros" class="btn-filtrar">
                        <i class="fas fa-filter"></i> Aplicar Filtros
                    </button>
                    <button id="btn_limpiar_filtros" class="btn-limpiar">
                        <i class="fas fa-times"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>

        <!-- Lista de candidatos en tarjetas -->
        <div class="seccion-principal">
            <div class="seccion-header">
                <h2><i class="fas fa-users"></i> Listado de Candidatos</h2>
                <div class="filtros-rapidos">
                    <button id="btn_exportar_excel" class="btn-exportar btn-sm">
                        <i class="fas fa-file-excel"></i> Exportar
                    </button>
                    <button id="btn_todos" class="btn-blue btn-sm active">Todos</button>
                    <button id="btn_remitidos" class="btn-blue btn-sm">Remitidos</button>
                    <button id="btn_preseleccionados" class="btn-yellow btn-sm">Preseleccionados</button>
                </div>
            </div>

            <div class="lista-candidatos-container">
                <p id="mensaje_cargando" class="loading-message">Cargando candidatos remitidos...</p>

                <div id="lista_candidatos" class="lista-candidatos">
                    <!-- Se llenará dinámicamente con tarjetas de candidatos -->
                </div>

                <p id="mensaje_vacio" class="empty-message" style="display: none;">
                    No se encontraron candidatos remitidos con los filtros seleccionados.
                </p>
            </div>

            <!-- Paginación -->
            <div id="paginacion_candidatos" class="paginacion"></div>
        </div>

        <!-- Modal para ver perfil completo -->
        <div id="modal_perfil_candidato" class="modal" style="display: none;">
            <div class="modal-overlay"></div>
            <div class="modal-contenido">
                <button class="modal-cerrar" id="btn_cerrar_modal" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-header">
                    <h3><i class="fas fa-user-circle"></i> Perfil del Candidato</h3>
                </div>
                <div class="modal-body" id="modal_body_perfil">
                    <!-- Se llenará dinámicamente -->
                </div>
            </div>
        </div>

        <!-- Modal para confirmar acciones -->
        <div id="modal_confirmar_accion" class="modal" style="display: none;">
            <div class="modal-overlay"></div>
            <div class="modal-contenido modal-sm">
                <button class="modal-cerrar" id="btn_cerrar_modal_confirmacion" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-header">
                    <h3><i class="fas fa-exclamation-triangle"></i> Confirmar Acción</h3>
                </div>
                <div class="modal-body">
                    <p id="mensaje_confirmacion">¿Está seguro que desea realizar esta acción?</p>
                    <div class="modal-actions">
                        <button id="btn_confirmar_accion" class="btn-green">
                            <i class="fas fa-check"></i> Sí, Confirmar
                        </button>
                        <button id="btn_cancelar_accion" class="btn-limpiar">
                            <i class="fas fa-times"></i> No, Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php
} else {
    echo "Acceso no Autorizado";
}
?>