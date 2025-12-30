// documentos_apoyo.js
document.addEventListener('DOMContentLoaded', function() {
    // Datos de ejemplo para recursos
    const recursos = {
        guias: [
            {
                id: 1,
                tipo: 'guia',
                titulo: 'Guía Completa para Publicar Vacantes',
                descripcion: 'Aprende paso a paso cómo crear y publicar vacantes de manera efectiva en nuestra plataforma.',
                icono: 'fas fa-briefcase',
                fecha: '2024-01-15',
                duracion: '15 min lectura',
                archivo: 'guia_publicar_vacantes.pdf',
                url: '#'
            },
            {
                id: 2,
                tipo: 'guia',
                titulo: 'Proceso de Selección Paso a Paso',
                descripcion: 'Conoce el proceso completo de selección de candidatos y cómo gestionar postulantes.',
                icono: 'fas fa-users',
                fecha: '2024-01-10',
                duracion: '20 min lectura',
                archivo: 'proceso_seleccion.pdf',
                url: '#'
            }
        ],
        tutoriales: [
            {
                id: 1,
                tipo: 'video',
                titulo: 'Cómo Usar el Panel de Empresa',
                descripcion: 'Video tutorial completo sobre el panel de control para empresas.',
                icono: 'fas fa-desktop',
                fecha: '2024-01-20',
                duracion: '8:30 min',
                videoUrl: '#',
                thumbnail: 'https://via.placeholder.com/320x180/005CA4/FFFFFF?text=Tutorial+Panel'
            },
            {
                id: 2,
                tipo: 'video',
                titulo: 'Gestión de Candidatos Preseleccionados',
                descripcion: 'Aprende a gestionar y contactar candidatos preseleccionados.',
                icono: 'fas fa-user-check',
                fecha: '2024-01-18',
                duracion: '12:15 min',
                videoUrl: '#',
                thumbnail: 'https://via.placeholder.com/320x180/FFCC00/000000?text=Gestión+Candidatos'
            }
        ],
        formatos: [
            {
                id: 1,
                tipo: 'formato',
                titulo: 'Plantilla de Descripción de Puesto',
                descripcion: 'Formato profesional para crear descripciones de puestos detalladas.',
                icono: 'fas fa-file-contract',
                fecha: '2024-01-12',
                formato: '.docx',
                tamano: '45 KB',
                archivo: 'plantilla_descripcion_puesto.docx',
                url: '#'
            },
            {
                id: 2,
                tipo: 'formato',
                titulo: 'Checklist de Entrevista',
                descripcion: 'Checklist completo para realizar entrevistas efectivas.',
                icono: 'fas fa-clipboard-check',
                fecha: '2024-01-05',
                formato: '.pdf',
                tamano: '120 KB',
                archivo: 'checklist_entrevista.pdf',
                url: '#'
            }
        ],
        legales: [
            {
                id: 1,
                tipo: 'pdf',
                titulo: 'Guía de Cumplimiento Legal Laboral',
                descripcion: 'Documento con toda la normativa legal aplicable a procesos de contratación.',
                icono: 'fas fa-balance-scale',
                fecha: '2024-01-22',
                formato: '.pdf',
                tamano: '2.5 MB',
                archivo: 'guia_legal_laboral.pdf',
                url: '#'
            }
        ],
        faq: [
            {
                pregunta: '¿Cómo puedo contactar a un candidato?',
                respuesta: 'Desde el panel de empresa, en la sección "Candidatos", selecciona el perfil del candidato y utiliza el botón "Contactar" para enviar un mensaje a través de nuestra plataforma.'
            },
            {
                pregunta: '¿Cuánto tiempo se publica una vacante?',
                respuesta: 'Las vacantes se publican por 30 días. Puedes renovarla desde tu panel de control antes de que expire.'
            },
            {
                pregunta: '¿Puedo descargar los CV de los candidatos?',
                respuesta: 'Sí, puedes descargar el CV de cada candidato desde su perfil. También puedes exportar listados completos en formato Excel.'
            }
        ]
    };

    // Inicializar tabs
    document.querySelectorAll('.categoria-tab-button').forEach(button => {
        button.addEventListener('click', function() {
            const categoria = this.getAttribute('data-categoria');
            cambiarCategoria(categoria);
        });
    });

    // Cargar recursos iniciales
    cargarRecursos('guias');

    // Inicializar FAQ
    inicializarFAQ();

    // Función para cambiar de categoría
    function cambiarCategoria(categoria) {
        // Actualizar botones activos
        document.querySelectorAll('.categoria-tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-categoria="${categoria}"]`).classList.add('active');

        // Actualizar contenido activo
        document.querySelectorAll('.categoria-recursos').forEach(contenido => {
            contenido.classList.remove('active');
        });
        document.getElementById(`categoria${capitalizar(categoria)}`).classList.add('active');

        // Cargar recursos de la categoría
        cargarRecursos(categoria);
    }

    // Función para cargar recursos
    function cargarRecursos(categoria) {
        const contenedor = document.getElementById(`grid${capitalizar(categoria)}`);
        
        if (!contenedor) return;

        // Limpiar contenedor
        contenedor.innerHTML = '';

        // Verificar si hay recursos en esta categoría
        if (!recursos[categoria] || recursos[categoria].length === 0) {
            contenedor.innerHTML = `
                <div class="no-recursos">
                    <i class="fas fa-inbox fa-3x"></i>
                    <h3>No hay recursos disponibles</h3>
                    <p>Próximamente añadiremos contenido para esta categoría.</p>
                </div>
            `;
            return;
        }

        // Cargar recursos según categoría
        recursos[categoria].forEach(recurso => {
            const card = crearCardRecurso(recurso, categoria);
            contenedor.appendChild(card);
        });
    }

    // Función para crear cards de recursos
    function crearCardRecurso(recurso, categoria) {
        const div = document.createElement('div');
        div.className = 'recurso-card';

        let contenido = '';

        if (categoria === 'tutoriales') {
            // Card para videos
            contenido = `
                <div class="video-card">
                    <div class="video-preview">
                        <img src="${recurso.thumbnail}" alt="${recurso.titulo}">
                        <div class="play-button" onclick="abrirVideo('${recurso.videoUrl}')">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="recurso-header">
                        <span class="recurso-tipo tipo-video">
                            <i class="fas fa-video"></i> Video
                        </span>
                        <h3 class="recurso-titulo">${recurso.titulo}</h3>
                        <p class="recurso-descripcion">${recurso.descripcion}</p>
                    </div>
                    <div class="recurso-body">
                        <div class="recurso-detalles">
                            <div class="recurso-detalle">
                                <i class="fas fa-calendar"></i>
                                <span>${formatearFecha(recurso.fecha)}</span>
                            </div>
                            <div class="recurso-detalle">
                                <i class="fas fa-clock"></i>
                                <span>${recurso.duracion}</span>
                            </div>
                        </div>
                    </div>
                    <div class="recurso-footer">
                        <button class="btn-recurso" onclick="abrirVideo('${recurso.videoUrl}')">
                            <i class="fas fa-play"></i> Ver Tutorial
                        </button>
                    </div>
                </div>
            `;
        } else if (categoria === 'faq') {
            // Las FAQ se manejan separadamente
            return null;
        } else {
            // Card para documentos
            let tipoClase = 'tipo-guia';
            let tipoTexto = 'Guía';
            
            if (recurso.tipo === 'pdf') {
                tipoClase = 'tipo-pdf';
                tipoTexto = 'PDF';
            } else if (recurso.tipo === 'formato') {
                tipoClase = 'tipo-formato';
                tipoTexto = 'Formato';
            }

            contenido = `
                <div class="recurso-header">
                    <span class="recurso-tipo ${tipoClase}">
                        <i class="${recurso.icono}"></i> ${tipoTexto}
                    </span>
                    <h3 class="recurso-titulo">${recurso.titulo}</h3>
                    <p class="recurso-descripcion">${recurso.descripcion}</p>
                </div>
                <div class="recurso-body">
                    <div class="recurso-detalles">
                        <div class="recurso-detalle">
                            <i class="fas fa-calendar"></i>
                            <span>${formatearFecha(recurso.fecha)}</span>
                        </div>
                        <div class="recurso-detalle">
                            <i class="fas fa-clock"></i>
                            <span>${recurso.duracion || recurso.tamano}</span>
                        </div>
                        ${recurso.formato ? `
                        <div class="recurso-detalle">
                            <i class="fas fa-file"></i>
                            <span>${recurso.formato}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
                <div class="recurso-footer">
                    <a href="${recurso.url}" class="btn-recurso" target="_blank">
                        <i class="fas fa-download"></i> Descargar ${tipoTexto}
                    </a>
                </div>
            `;
        }

        div.innerHTML = contenido;
        return div;
    }

    // Función para inicializar FAQ
    function inicializarFAQ() {
        const contenedor = document.getElementById('contenedorFaq');
        
        if (!contenedor) return;

        recursos.faq.forEach((item, index) => {
            const faqItem = document.createElement('div');
            faqItem.className = 'faq-item';
            faqItem.innerHTML = `
                <button class="faq-question">
                    <span>${item.pregunta}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>${item.respuesta}</p>
                </div>
            `;
            
            faqItem.querySelector('.faq-question').addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
            
            contenedor.appendChild(faqItem);
        });
    }

    // Función auxiliar para capitalizar
    function capitalizar(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }

    // Función para formatear fecha
    function formatearFecha(fechaStr) {
        const fecha = new Date(fechaStr);
        return fecha.toLocaleDateString('es-ES', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }
});

// Funciones globales
function abrirVideo(url) {
    // En una implementación real, abriría el video en un modal o nueva pestaña
    alert(`En una implementación real, se abriría el video: ${url}`);
    // window.open(url, '_blank');
}

function descargarRecurso(url, nombre) {
    // Simular descarga
    console.log(`Descargando: ${nombre} desde ${url}`);
    // En implementación real: window.location.href = url;
}