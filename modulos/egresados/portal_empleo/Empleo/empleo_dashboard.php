<?php
if (isset($pattern)) {
    ?>

    <link rel="stylesheet" href="modulos/egresados/portal_empleo/Empleo/css/empleo_dashboard.css?<?php echo time(); ?>">
    <script src="modulos/egresados/portal_empleo/Empleo/js/empleo_dashboard.js?<?php echo time(); ?>"></script>

    <input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global"
        value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

    <div class="dashboard-wrapper">

        <!-- SIDEBAR IZQUIERDO -->
        <aside class="sidebar-left">

            <!-- Info del Usuario -->
            <div class="user-info">
                <div class="user-avatar">S</div>
                <div class="user-name">Bienvenida, <strong>Supervisora</strong></div>
            </div>

            <!-- Portal de Servicios -->
            <div>
                <h3 class="sidebar-title">Portal de Servicios</h3>
                <nav>
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link" id="lnk_registro_orientacion">
                                <span class="nav-icon">📋</span>
                                <span>Registro de Orientación</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <span class="nav-icon">👥</span>
                                <span>Seguimiento de Orientaciones</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Botones de Acción dentro del sidebar -->
            <div class="sidebar-buttons-section">
                <h3 class="sidebar-title">Acciones Rápidas</h3>
                <div class="sidebar-action-buttons">
                    <button class="sidebar-action-btn" id="btn_moderacion_vacantes">
                        <span class="btn-icon">✅</span>
                        <span>Moderación de Vacante</span>
                    </button>
                    <button class="sidebar-action-btn" id="btn_resmision_hoja_vida">
                        <span class="btn-icon">📄</span>
                        <span>Remisión Hoja de Vida</span>
                    </button>
                    <button class="sidebar-action-btn" id="btn_parametrizacion_de_empleos">
                        <span class="btn-icon">🏢</span>
                        <span>Validación Empresas</span>
                    </button>
                    <button class="sidebar-action-btn" id="btn_reporte_empleo">
                        <span class="btn-icon">📊</span>
                        <span>Reporte de Empleo</span>
                    </button>
                    <button class="sidebar-action-btn" id="btn_exportacion_spe">
                        <span class="btn-icon">📤</span>
                        <span>Exportación SPE</span>
                    </button>
                </div>
            </div>

        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="main-content">

            <!-- Estadísticas -->
            <section class="stats-section">

                <h2 class="section-title">Estadísticas de Rendimiento</h2>

                <div class="charts-container">
                    <div class="charts-grid">

                        <div class="chart-card">
                            <h3 class="chart-title">Orientaciones</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Tipos de Orientaciones</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Número de Vacantes por Empresa y Perfil</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Hojas de Vida Aplicadas</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Hojas de Vida Preseleccionadas</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Hojas de Vida Remitidas</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Hojas de Vida Rechazadas</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Hojas de Vida Seleccionadas</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Colocados (Quedó Trabajando)</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                        <div class="chart-card">
                            <h3 class="chart-title">Estadística de Nivel de Satisfacción</h3>
                            <div class="chart-content">[Gráfico]</div>
                        </div>

                    </div>
                </div>

            </section>

        </main>

    </div>

    <?php
} else {
    echo "Acceso no Autorizado";
}
?>