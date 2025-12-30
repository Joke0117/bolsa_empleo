<?php
if (isset($pattern)) {
    ?>
    <link rel="stylesheet"
        href="modulos/egresados/portal_empleo/Empresas/css/empresa_documentos_apoyo.css?<?php echo time(); ?>">
    <script src="modulos/egresados/portal_empleo/Empresas/js/empresa_documentos_apoyo.js?<?php echo time(); ?>"></script>

    <div class="contenido-principal-documentos">
        <!-- Header de página -->
        <div class="page-header-documentos">
            <h1 class="page-title-documentos">Recursos de Apoyo para Empresas</h1>
            <p class="page-subtitle-documentos">Guías, tutoriales y documentación para optimizar el uso de la plataforma</p>
        </div>

        <!-- Menu de categorías -->
        <div class="categorias-recursos">
            <div class="categorias-tabs-menu">
                <ul class="categorias-tabs-list" id="categoriasTabs">
                    <li class="categoria-tab-item">
                        <button class="categoria-tab-button active" data-categoria="guias">
                            <i class="fas fa-book-open"></i>
                            Guías Prácticas
                        </button>
                    </li>
                    <li class="categoria-tab-item">
                        <button class="categoria-tab-button" data-categoria="tutoriales">
                            <i class="fas fa-video"></i>
                            Video Tutoriales
                        </button>
                    </li>
                    <li class="categoria-tab-item">
                        <button class="categoria-tab-button" data-categoria="formatos">
                            <i class="fas fa-file-alt"></i>
                            Formatos y Plantillas
                        </button>
                    </li>
                    <li class="categoria-tab-item">
                        <button class="categoria-tab-button" data-categoria="legales">
                            <i class="fas fa-gavel"></i>
                            Normativa Legal
                        </button>
                    </li>
                    <li class="categoria-tab-item">
                        <button class="categoria-tab-button" data-categoria="faq">
                            <i class="fas fa-question-circle"></i>
                            Preguntas Frecuentes
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contenedor de recursos -->
        <div class="recursos-container">
            <!-- Categoría: Guías Prácticas -->
            <div class="categoria-recursos active" id="categoriaGuias">
                <div class="recursos-grid" id="gridGuias">
                    <!-- Los recursos se cargarán dinámicamente aquí -->
                </div>
            </div>

            <!-- Categoría: Video Tutoriales -->
            <div class="categoria-recursos" id="categoriaTutoriales">
                <div class="recursos-grid" id="gridTutoriales">
                    <!-- Los recursos se cargarán dinámicamente aquí -->
                </div>
            </div>

            <!-- Categoría: Formatos y Plantillas -->
            <div class="categoria-recursos" id="categoriaFormatos">
                <div class="recursos-grid" id="gridFormatos">
                    <!-- Los recursos se cargarán dinámicamente aquí -->
                </div>
            </div>

            <!-- Categoría: Normativa Legal -->
            <div class="categoria-recursos" id="categoriaLegales">
                <div class="recursos-grid" id="gridLegales">
                    <!-- Los recursos se cargarán dinámicamente aquí -->
                </div>
            </div>

            <!-- Categoría: Preguntas Frecuentes -->
            <div class="categoria-recursos" id="categoriaFaq">
                <div class="faq-container" id="contenedorFaq">
                    <!-- Las preguntas frecuentes se cargarán aquí -->
                </div>
            </div>
        </div>

        <!-- Sección de contacto para más ayuda -->
        <div class="seccion-contacto-apoyo">
            <div class="contacto-card">
                <div class="contacto-icono">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="contacto-contenido">
                    <h3>¿Necesitas más ayuda?</h3>
                    <p>Nuestro equipo de soporte está disponible para asistirte</p>
                    <div class="contacto-opciones">
                        <a href="mailto:soporte@empresa.com" class="btn-contacto">
                            <i class="fas fa-envelope"></i> Contactar por Email
                        </a>
                        <a href="tel:+573001234567" class="btn-contacto">
                            <i class="fas fa-phone"></i> Llamar al Soporte
                        </a>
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