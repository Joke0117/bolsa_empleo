<?php
if (isset($pattern)) {
    ?>

    <link rel="stylesheet" href="modulos/egresados/portal_empleo/Empresas/css/empresa_dashboard.css?<?php echo time(); ?>">
    <script src="modulos/egresados/portal_empleo/Empresas/js/empresa_dashboard.js?<?php echo time(); ?>"></script>


    <input type="hidden" name="codigo_empresa_global" id="codigo_empresa_global"
        value="<?php echo $_SESSION['codigo_origen'] ?? '1'; ?>">
    <input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global"
        value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

    <div class="contenido-principal">

        <aside class="sidebar-left">
            <!-- Info del Usuario -->
            <div class="user-info">
                <div class="user-avatar">S</div>
                <div class="user-name">Bienvenid@, <strong>Empresa</strong></div>
            </div>
            <!-- CORRECCIÓN: Botones de Acciones Rápidas dentro del aside -->
            <div class="seccion-principal dashboard-quick-actions" style="margin-top: 30px;">
                <h2>Acciones Rápidas</h2>
                <div class="action-buttons-wrapper">
                    <button class="btn-line-blue" id="btn_accion_crear_vacante">Crear Nueva Vacante</button>
                    <button class="button_green" id="btn_accion_buscar_oferentes">Buscar Egresados</button>
                    <button class="button_yellow" id="btn_accion_perfil_empresa" name="btn_accion_perfil_empresa">Perfil
                        Empresa</button>
                    <button class="button_orange" id="btn_accion_recursos_apoyo" name="btn_accion_recursos_apoyo">Ver
                        Recursos
                        de Apoyo</button>
                    <button class="btn-line-red" id="btn_ver_remitidos">Ver remitidos</button>
                    <button class="button_purple" id="btn_agendar_citas" name="btn_agendar_citas">Agendar citas</button>
                </div>
            </div>

        </aside>

        <div style="flex: 1;">
            <div class="page-header"
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
                <h1 class="page-title" style="margin: 0;">Estadisticas</h1>

                <!-- Componente de Notificaciones -->
                <div class="notifications-container">
                    <button class="notifications-btn" id="notificationsBtn" aria-label="Notificaciones">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="notifications-badge" id="notificationsBadge">5</span>
                    </button>

                    <div class="notifications-panel" id="notificationsPanel">
                        <div class="notifications-header">
                            <h3 class="notifications-title">Notificaciones</h3>
                            <button class="notifications-mark-read" id="markAllRead">
                                Marcar todo leído
                            </button>
                        </div>

                        <div class="notifications-list" id="notificationsList">

                            <div class="notification-item unread" data-id="1">
                                <div class="notification-icon type-success">
                                    👤
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">Nueva postulación recibida</p>
                                    <p class="notification-message">Juan Pérez se ha postulado a la vacante de
                                        "Desarrollador
                                        Full Stack"</p>
                                    <span class="notification-time">hace 5 minutos</span>
                                </div>
                                <span class="notification-dot"></span>
                            </div>

                            <div class="notification-item unread" data-id="2">
                                <div class="notification-icon type-info">
                                    📋
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">Vacante próxima a vencer</p>
                                    <p class="notification-message">La vacante "Ingeniero de Software" vence en 3 días</p>
                                    <span class="notification-time">hace 2 horas</span>
                                </div>
                                <span class="notification-dot"></span>
                            </div>

                            <div class="notification-item" data-id="3">
                                <div class="notification-icon type-warning">
                                    ⚠️
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">Actualización de perfil</p>
                                    <p class="notification-message">Recuerda completar la información de tu empresa para
                                        mejorar
                                        tu visibilidad</p>
                                    <span class="notification-time">hace 1 día</span>
                                </div>
                            </div>

                            <div class="notification-item" data-id="4">
                                <div class="notification-icon type-success">
                                    ✅
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">Candidato preseleccionado</p>
                                    <p class="notification-message">Has preseleccionado a María García para entrevista</p>
                                    <span class="notification-time">hace 2 días</span>
                                </div>
                            </div>

                            <div class="notification-item" data-id="5">
                                <div class="notification-icon type-info">
                                    📢
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">Bienvenido al portal</p>
                                    <p class="notification-message">Gracias por unirte. Explora todas las funcionalidades
                                        disponibles</p>
                                    <span class="notification-time">hace 5 días</span>
                                </div>
                            </div>

                        </div>

                        <div class="notifications-footer">
                            <a href="?modulo=Notificaciones&opcion=ver_todas" class="notifications-view-all">
                                Ver todas las notificaciones →
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Fin Componente de Notificaciones -->
            </div>

            <div class="seccion-principal">
                <div class="dashboard-grid-stats">
                    <div href="?modulo=Empresas&opcion=empresa_vacantes" class="stat-card" id="card_vacantes_activas">
                        <span class="stat-icon">📋</span>
                        <span class="stat-number" id="stat_vacantes_activas">0</span>
                        <span class="stat-label">Vacantes Activas</span>
                    </div>

                    <div href="?modulo=Empresas&opcion=empresa_vacantes&filtro=nuevos" class="stat-card"
                        id="card_postulantes_nuevos">
                        <span class="stat-icon">👥</span>
                        <span class="stat-number" id="stat_postulantes_nuevos">0</span>
                        <span class="stat-label">Nuevos Postulantes</span>
                    </div>

                    <div href="?modulo=Empresas&opcion=empresa_vacantes&filtro=preseleccionados" class="stat-card"
                        id="card_preseleccionados">
                        <span class="stat-icon">⭐</span>
                        <span class="stat-number" id="stat_preseleccionados">0</span>
                        <span class="stat-label">Preseleccionados</span>
                    </div>

                    <div href="?modulo=Empresas&opcion=empresa_vacantes&filtro=remitidos" class="stat-card"
                        id="card_remitidos">
                        <span class="stat-icon">📤</span>
                        <span class="stat-number" id="stat_remitidos">0</span>
                        <span class="stat-label">Candidatos Remitidos</span>
                    </div>
                </div>
            </div>

            <div class="seccion-principal postulantes-section">
                <h2>Postulantes Recientes</h2>

                <p id="mensaje_cargando_postulantes" class="loading-message">Cargando actividad reciente...</p>

                <table width="100%" border="0" id="tablaPostulantesRecientes" class="tabla_2" style="display: none;">
                    <thead>
                        <tr>
                            <th>Egresado</th>
                            <th>Vacante Aplicada</th>
                            <th>Fecha de Postulación</th>
                            <th>Estado Actual</th>
                            <th style="width: 150px; text-align: center;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-button-group" style="text-align: right; border-top: none; margin-top: 15px;">
                    <a href="?modulo=Empresas&opcion=empresa_vacantes" id="link_ver_todas_postulaciones"
                        class="link-ver-mas">Ver todas las vacantes &rarr;</a>
                </div>
            </div>
        </div>
    </div>
    <?php
} else {
    echo "Acceso no Autorizado";
}
?>