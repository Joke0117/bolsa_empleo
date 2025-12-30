<?php

if (isset($pattern)) {
?>

<link rel="stylesheet" href="modulos/egresados/portal_empleo/Empleo/css/empleo_generar_reportes.css?<?php echo time(); ?>">
<script src="modulos/egresados/portal_empleo/Empleo/js/empleo_generar_reportes.js?<?php echo time(); ?>"></script>

<input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global" value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

<div class="contenido-principal">

    <div class="seccion-filtros">
        <form name="formFiltrosReporte" id="formFiltrosReporte" method="get">
            <div class="grupo-filtro">
                <p>
                    <label for="filtro_empresa">Seleccionar Empresa:</label>
                    <select name="empresa" id="filtro_empresa">
                        <option value="">Todas las empresas...</option>
                        </select>
                </p>
                <p>
                    <label for="filtro_estado">Estado de Postulación:</label>
                    <select name="estado" id="filtro_estado">
                        <option value="">Todos los estados de reporte...</option>
                        <option value="3" selected>Remitida</option>
                        <option value="6">Descartada / Rechazada</option>
                    </select>
                </p>
            </div>

            <div class="form-button-group">
                <button class="button_blue" type="submit" id="btn_generar_reporte">
                    <i class="fa fa-search"></i> Consultar Postulaciones
                </button>
                <button class="button_red" type="reset" id="btn_limpiar_reporte">Limpiar</button>
            </div>
        </form>
    </div>

    <hr>

    <div class="seccion-resultados">
        <div class="header-resultados">
            <h2>Postulaciones Pendientes de Reporte (<span id="contador_resultados_reporte">0</span>)</h2>
        </div>

        <div id="contenedor_tabla_reporte">
            <p id="mensaje_cargando_reporte" style="display: none;">Buscando información...</p>
            <p id="mensaje_vacio_reporte">Use los filtros superiores para listar las postulaciones.</p>
            
            <table width="100%" border="0" id="tablaReporteColocacion" class="tabla_2" style="display: none;">
                <thead>
                    <tr>
                        <th>Candidato (Egresado)</th>
                        <th>Vacante</th>
                        <th>Empresa</th>
                        <th style="text-align: center;">Estado Actual</th>
                        <th style="text-align: center;">Acción</th>
                    </tr>
                </thead>
                <tbody id="tbody_reporte">
                    </tbody>
            </table>
        </div>
    </div>

</div>
<?php
} else {
    echo "Acceso no Autorizado";
}
?>