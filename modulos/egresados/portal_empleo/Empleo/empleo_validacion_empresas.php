<?php
if (isset($pattern)) {
?>

<link rel="stylesheet" href="modulos/egresados/portal_empleo/Empleo/css/empleo_validacion_empresas.css?<?php echo time(); ?>">
<script src="modulos/egresados/portal_empleo/Empleo/js/empleo_validacion_empresas.js?<?php echo time(); ?>"></script>

<input type="hidden" name="usuario_sistema_global" id="usuario_sistema_global" value="<?php echo $_SESSION['codigo_usuario'] ?? ''; ?>">

<div class="contenido-principal">
    <div class="seccion-principal">
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <div class="alert-contenido">
                <span class="alert-titulo">Proceso de Verificación</span>
                <p>Aquí se listan las empresas recién registradas. Por favor, verifique el <strong>NIT en el RUES</strong> y revise los documentos adjuntos antes de proceder con la aprobación.</p>
            </div>
        </div>

        <div id="contenedor_tabla_validacion">
             <p id="mensaje_cargando" style="display: none;">Cargando empresas pendientes...</p>
             
             <table id="tablaEmpresasPendientes" class="tabla_2">
                <thead>
                    <tr>
                        <th>NIT</th>
                        <th>Razón Social</th>
                        <th>Fecha Registro</th>
                        <th>Documentos (PDF)</th>
                        <th>Verificación Externa</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
             </table>
             
             <p id="mensaje_vacio" style="display: none;">No hay empresas pendientes de validación.</p>

             <div id="paginacion_validacion" class="paginacion"></div>
        </div>

    </div>

</div>
<?php
} else {
    echo "Acceso no Autorizado";
}
?>