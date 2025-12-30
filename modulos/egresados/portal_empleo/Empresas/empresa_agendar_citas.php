<?php

if (isset($pattern)) {
    ?>
    <link rel="stylesheet"
        href="modulos/egresados/portal_empleo/Empresas/css/empresa_agendar_citas.css?<?php echo time(); ?>">
    <link rel="stylesheet"
        href="modulos/egresados/portal_empleo/componentes/notifications/css/notifications.css?<?php echo time(); ?>">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/es.global.min.js'></script>
    <script src="modulos/egresados/portal_empleo/Empresas/js/empresa_agendar_citas.js?<?php echo time(); ?>"></script>

    <input type="hidden" name="codigo_empresa_global" id="codigo_empresa_global"
        value="<?php echo $_SESSION['codigo_origen'] ?? '1'; ?>">
    <input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global"
        value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

    <div class="contenido-principal">

        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Preseleccionados</span>
                        <span class="stat-number" id="stat_preseleccionados">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Citas Pendientes</span>
                        <span class="stat-number" id="stat_citas_pendientes">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Citas Confirmadas</span>
                        <span class="stat-number" id="stat_citas_confirmadas">0</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Citas Canceladas</span>
                        <span class="stat-number" id="stat_citas_canceladas">0</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="layout-dos-columnas">
            <div class="columna-candidatos">
                <div class="seccion-principal">
                    <div class="seccion-header">
                        <h2><i class="fas fa-users"></i> Candidatos Preseleccionados</h2>
                        <div class="filtros-rapidos">
                            <button id="btn_todos" class="btn-blue btn-sm active">Todos</button>
                            <button id="btn_sin_cita" class="btn-yellow btn-sm">Sin Cita</button>
                            <button id="btn_con_cita" class="btn-green btn-sm">Con Cita</button>
                        </div>
                    </div>

                    <div class="filtros-section">
                        <div class="filtros-wrapper">
                            <div class="filtro-item">
                                <label for="filtro_vacante_cita">
                                    <i class="fas fa-briefcase"></i> Vacante
                                </label>
                                <select id="filtro_vacante_cita" class="filtro-select">
                                    <option value="">Todas las vacantes</option>
                                </select>
                            </div>

                            <div class="filtro-item">
                                <label for="filtro_buscar_candidato">
                                    <i class="fas fa-search"></i> Buscar Candidato
                                </label>
                                <input type="text" id="filtro_buscar_candidato" class="filtro-input"
                                    placeholder="Nombre del candidato...">
                            </div>

                            <div class="filtro-item">
                                <button id="btn_filtrar_candidatos" class="btn-filtrar">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                                <button id="btn_limpiar_filtros_cita" class="btn-limpiar">
                                    <i class="fas fa-times"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="lista-candidatos-container">
                        <p id="mensaje_cargando_candidatos" class="loading-message">Cargando candidatos preseleccionados...
                        </p>

                        <div id="lista_candidatos" class="lista-candidatos">
                        </div>

                        <p id="mensaje_vacio_candidatos" class="empty-message" style="display: none;">
                            No se encontraron candidatos preseleccionados.
                        </p>
                    </div>
                </div>
            </div>

            <div class="columna-calendario">
                <div class="seccion-principal">
                    <div class="seccion-header">
                        <h2><i class="fas fa-calendar-day"></i> Calendario de Citas</h2>
                    </div>

                    <div class="calendario-container">
                        <div id="calendario_citas"></div>
                    </div>

                    <div class="formulario-cita-container" style="display: none;" id="formulario_cita">
                        <div class="form-header">
                            <h3><i class="fas fa-clock"></i> Agendar Nueva Cita</h3>
                        </div>

                        <form id="form_agendar_cita" class="form-cita">
                            <input type="hidden" id="candidato_id">
                            <input type="hidden" id="postulacion_id">

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="candidato_nombre">
                                        <i class="fas fa-user"></i> Candidato
                                    </label>
                                    <input type="text" id="candidato_nombre" class="filtro-input" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="cita_fecha">
                                        <i class="fas fa-calendar"></i> Fecha
                                    </label>
                                    <input type="date" id="cita_fecha" class="filtro-input" required>
                                </div>

                                <div class="form-group">
                                    <label for="cita_hora">
                                        <i class="fas fa-clock"></i> Hora
                                    </label>
                                    <select id="cita_hora" class="filtro-select" required>
                                        <option value="">Seleccionar hora</option>
                                        <option value="08:00">08:00 AM</option>
                                        <option value="09:00">09:00 AM</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="14:00">02:00 PM</option>
                                        <option value="15:00">03:00 PM</option>
                                        <option value="16:00">04:00 PM</option>
                                        <option value="17:00">05:00 PM</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="cita_modalidad">
                                        <i class="fas fa-video"></i> Modalidad
                                    </label>
                                    <select id="cita_modalidad" class="filtro-select" required>
                                        <option value="">Seleccionar modalidad</option>
                                        <option value="presencial">Presencial</option>
                                        <option value="virtual">Virtual</option>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label for="cita_lugar">
                                        <i class="fas fa-map-marker-alt"></i> Lugar / Enlace
                                    </label>
                                    <input type="text" id="cita_lugar" class="filtro-input"
                                        placeholder="Dirección o enlace de la reunión" required>
                                </div>

                                <div class="form-group full-width">
                                    <label for="cita_notas">
                                        <i class="fas fa-sticky-note"></i> Notas adicionales
                                    </label>
                                    <textarea id="cita_notas" class="filtro-input" rows="3"
                                        placeholder="Información adicional para el candidato..."></textarea>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-green">
                                    <i class="fas fa-calendar-check"></i> Agendar Cita
                                </button>
                                <button type="button" id="btn_cancelar_cita" class="btn-limpiar">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="info-cita-container" id="info_cita_container">
                        <div class="info-cita-header">
                            <h3><i class="fas fa-info-circle"></i> Información de la Cita</h3>
                        </div>
                        <div class="info-cita-body" id="info_cita_body">
                            <p class="empty-message">Seleccione una cita del calendario para ver los detalles.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="modal_detalle_candidato" class="modal" style="display: none;">
            <div class="modal-overlay"></div>
            <div class="modal-contenido">
                <button class="modal-cerrar" id="btn_cerrar_modal_candidato" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-header">
                    <h3><i class="fas fa-user-circle"></i> Perfil del Candidato</h3>
                </div>
                <div class="modal-body" id="modal_body_candidato">
                </div>
            </div>
        </div>

        <div id="modal_confirmar_cancelacion" class="modal" style="display: none;">
            <div class="modal-overlay"></div>
            <div class="modal-contenido modal-sm">
                <button class="modal-cerrar" id="btn_cerrar_modal_cancelacion" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-header">
                    <h3><i class="fas fa-exclamation-triangle"></i> Confirmar Cancelación</h3>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro que desea cancelar esta cita?</p>
                    <div class="modal-actions">
                        <button id="btn_confirmar_cancelacion" class="btn-red">
                            <i class="fas fa-times"></i> Sí, Cancelar Cita
                        </button>
                        <button id="btn_cancelar_accion" class="btn-limpiar">
                            <i class="fas fa-arrow-left"></i> No, Volver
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