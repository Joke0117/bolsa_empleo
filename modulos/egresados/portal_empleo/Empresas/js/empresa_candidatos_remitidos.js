/* ========================================
   CANDIDATOS REMITIDOS - JavaScript Inicial
   Funcionalidad básica para pruebas
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
    // =============================================
    // VARIABLES GLOBALES
    // =============================================
    const codigoEmpresa = document.getElementById('codigo_empresa_global')?.value;
    const usuarioSistema = document.getElementById('usuario_sistema_global')?.value;
    const ajaxBaseUrl = 'modulos/egresados/portal_empleo/Empresas/ajax/';
    
    let candidatosData = [];
    let candidatosFiltrados = [];
    let paginaActual = 1;
    const itemsPorPagina = 12;

    // Referencias DOM
    const listaCandidatos = document.getElementById('lista_candidatos');
    const mensajeCargando = document.getElementById('mensaje_cargando');
    const mensajeVacio = document.getElementById('mensaje_vacio');
    const paginacionContainer = document.getElementById('paginacion_candidatos');
    
    // Estadísticas
    const statTotalRemitidos = document.getElementById('stat_total_remitidos');
    const statPendientes = document.getElementById('stat_pendientes');
    const statPreseleccionados = document.getElementById('stat_preseleccionados');
    const statConCita = document.getElementById('stat_con_cita');
    
    // Filtros
    const filtroVacante = document.getElementById('filtro_vacante');
    const filtroEstado = document.getElementById('filtro_estado');
    const filtroBuscar = document.getElementById('filtro_buscar');
    const btnAplicarFiltros = document.getElementById('btn_aplicar_filtros');
    const btnLimpiarFiltros = document.getElementById('btn_limpiar_filtros');
    
    // Botones rápidos
    const btnTodos = document.getElementById('btn_todos');
    const btnRemitidos = document.getElementById('btn_remitidos');
    const btnPreseleccionados = document.getElementById('btn_preseleccionados');
    const btnExportar = document.getElementById('btn_exportar_excel');
    
    // Modales
    const modalPerfil = document.getElementById('modal_perfil_candidato');
    const modalConfirmar = document.getElementById('modal_confirmar_accion');
    const btnCerrarModal = document.getElementById('btn_cerrar_modal');
    const btnCerrarModalConfirmacion = document.getElementById('btn_cerrar_modal_confirmacion');

    // =============================================
    // VALIDACIÓN INICIAL
    // =============================================
    if (!codigoEmpresa || !usuarioSistema) {
        console.error('Error: Faltan códigos de sesión');
        mostrarMensaje('Error: Información de sesión no disponible', 'error');
        return;
    }

    // =============================================
    // FUNCIONES AJAX
    // =============================================
    async function llamarAjax(archivo, metodo = 'GET', datos = null) {
        const url = `${ajaxBaseUrl}${archivo}`;
        const options = {
            method: metodo,
            headers: { 'Content-Type': 'application/json' }
        };

        if (datos) {
            if (metodo === 'GET') {
                const params = new URLSearchParams(datos);
                return fetch(`${url}?${params}`, options);
            } else {
                options.body = JSON.stringify(datos);
            }
        }

        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch (error) {
            console.error('Error en AJAX:', error);
            throw error;
        }
    }

    // =============================================
    // CARGAR DATOS INICIALES
    // =============================================
    async function cargarDatosIniciales() {
        try {
            mensajeCargando.style.display = 'block';
            listaCandidatos.style.display = 'none';
            mensajeVacio.style.display = 'none';

            // Simular datos mientras se implementa el backend
            // TODO: Reemplazar con llamada real al servidor
            await simularCargaDatos();
            
            // Cargar vacantes para filtro
            await cargarVacantes();
            
            // Renderizar candidatos
            aplicarFiltros();
            actualizarEstadisticas();
            
        } catch (error) {
            console.error('Error cargando datos:', error);
            mostrarMensaje('Error al cargar candidatos', 'error');
            mensajeCargando.style.display = 'none';
            mensajeVacio.style.display = 'block';
            mensajeVacio.textContent = 'Error al cargar los datos. Por favor, recarga la página.';
        }
    }

    // =============================================
    // SIMULAR DATOS (TEMPORAL)
    // =============================================
    async function simularCargaDatos() {
        // Simulación de datos - Reemplazar con llamada real
        return new Promise((resolve) => {
            setTimeout(() => {
                candidatosData = [
                    {
                        id: 1,
                        codigo_postulacion: 'POST001',
                        codigo_egresado: 'EGR001',
                        nombre: 'Juan Carlos Pérez García',
                        vacante: 'Desarrollador Full Stack',
                        codigo_vacante: 'VAC001',
                        fecha_remision: '2024-01-15',
                        estado: 3,
                        estado_nombre: 'Remitido',
                        perfil: 'Desarrollador con 3 años de experiencia en React y Node.js',
                        email: 'juan.perez@email.com',
                        telefono: '300-123-4567'
                    },
                    {
                        id: 2,
                        codigo_postulacion: 'POST002',
                        codigo_egresado: 'EGR002',
                        nombre: 'María Fernanda López Martínez',
                        vacante: 'Analista de Datos',
                        codigo_vacante: 'VAC002',
                        fecha_remision: '2024-01-14',
                        estado: 2,
                        estado_nombre: 'Preseleccionado',
                        perfil: 'Especialista en análisis de datos con Python y Power BI',
                        email: 'maria.lopez@email.com',
                        telefono: '310-234-5678'
                    },
                    {
                        id: 3,
                        codigo_postulacion: 'POST003',
                        codigo_egresado: 'EGR003',
                        nombre: 'Carlos Alberto Rodríguez Silva',
                        vacante: 'Desarrollador Full Stack',
                        codigo_vacante: 'VAC001',
                        fecha_remision: '2024-01-13',
                        estado: 4,
                        estado_nombre: 'Con Cita Agendada',
                        perfil: 'Full Stack Developer especializado en Vue.js y Laravel',
                        email: 'carlos.rodriguez@email.com',
                        telefono: '320-345-6789'
                    },
                    {
                        id: 4,
                        codigo_postulacion: 'POST004',
                        codigo_egresado: 'EGR004',
                        nombre: 'Ana María González Torres',
                        vacante: 'Diseñadora UX/UI',
                        codigo_vacante: 'VAC003',
                        fecha_remision: '2024-01-12',
                        estado: 3,
                        estado_nombre: 'Remitido',
                        perfil: 'Diseñadora con experiencia en Figma y Adobe XD',
                        email: 'ana.gonzalez@email.com',
                        telefono: '315-456-7890'
                    },
                    {
                        id: 5,
                        codigo_postulacion: 'POST005',
                        codigo_egresado: 'EGR005',
                        nombre: 'Luis Fernando Ramírez Díaz',
                        vacante: 'Analista de Datos',
                        codigo_vacante: 'VAC002',
                        fecha_remision: '2024-01-11',
                        estado: 2,
                        estado_nombre: 'Preseleccionado',
                        perfil: 'Data Analyst con conocimientos en SQL y Tableau',
                        email: 'luis.ramirez@email.com',
                        telefono: '305-567-8901'
                    }
                ];
                resolve();
            }, 800);
        });
    }

    // =============================================
    // CARGAR VACANTES PARA FILTRO
    // =============================================
    async function cargarVacantes() {
        // Simulación - Reemplazar con llamada real
        const vacantes = [
            { id: 'VAC001', nombre: 'Desarrollador Full Stack' },
            { id: 'VAC002', nombre: 'Analista de Datos' },
            { id: 'VAC003', nombre: 'Diseñadora UX/UI' }
        ];

        vacantes.forEach(vac => {
            const option = document.createElement('option');
            option.value = vac.id;
            option.textContent = vac.nombre;
            filtroVacante.appendChild(option);
        });
    }

    // =============================================
    // RENDERIZAR CANDIDATOS
    // =============================================
    function renderizarCandidatos() {
        listaCandidatos.innerHTML = '';
        mensajeCargando.style.display = 'none';

        if (candidatosFiltrados.length === 0) {
            listaCandidatos.style.display = 'none';
            mensajeVacio.style.display = 'block';
            return;
        }

        listaCandidatos.style.display = 'grid';
        mensajeVacio.style.display = 'none';

        // Calcular índices para paginación
        const inicio = (paginaActual - 1) * itemsPorPagina;
        const fin = inicio + itemsPorPagina;
        const candidatosPagina = candidatosFiltrados.slice(inicio, fin);

        candidatosPagina.forEach(candidato => {
            const card = crearTarjetaCandidato(candidato);
            listaCandidatos.appendChild(card);
        });

        renderizarPaginacion();
    }

    // =============================================
    // CREAR TARJETA DE CANDIDATO
    // =============================================
    function crearTarjetaCandidato(candidato) {
        const card = document.createElement('div');
        card.className = `candidato-card ${obtenerClaseEstado(candidato.estado)}`;
        card.dataset.id = candidato.id;

        const fechaFormateada = formatearFecha(candidato.fecha_remision);
        const estadoClass = obtenerClaseEstado(candidato.estado);

        card.innerHTML = `
            <div class="candidato-header">
                <h3 class="candidato-nombre">${candidato.nombre}</h3>
                <span class="candidato-estado ${estadoClass}">${candidato.estado_nombre}</span>
            </div>
            
            <p class="candidato-vacante">
                <i class="fas fa-briefcase"></i> ${candidato.vacante}
            </p>
            
            <div class="candidato-info">
                <div class="info-item">
                    <i class="fas fa-calendar"></i>
                    <span class="info-label">Remitido:</span>
                    <span class="info-value">${fechaFormateada}</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span class="info-label">Email:</span>
                    <span class="info-value">${candidato.email}</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span class="info-label">Teléfono:</span>
                    <span class="info-value">${candidato.telefono}</span>
                </div>
            </div>
            
            <div class="candidato-actions">
                <button class="btn-ver-perfil" data-id="${candidato.id}">
                    <i class="fas fa-user"></i> Ver Perfil
                </button>
                ${candidato.estado === 3 ? `
                    <button class="btn-preseleccionar" data-id="${candidato.id}">
                        <i class="fas fa-star"></i> Preseleccionar
                    </button>
                ` : ''}
                ${candidato.estado === 2 ? `
                    <button class="btn-agendar-cita" data-id="${candidato.id}">
                        <i class="fas fa-calendar-check"></i> Agendar Cita
                    </button>
                ` : ''}
                <button class="btn-descartar" data-id="${candidato.id}">
                    <i class="fas fa-times"></i> Descartar
                </button>
            </div>
        `;

        // Event listeners para botones
        const btnVerPerfil = card.querySelector('.btn-ver-perfil');
        const btnPreseleccionar = card.querySelector('.btn-preseleccionar');
        const btnAgendarCita = card.querySelector('.btn-agendar-cita');
        const btnDescartar = card.querySelector('.btn-descartar');

        btnVerPerfil?.addEventListener('click', (e) => {
            e.stopPropagation();
            verPerfilCandidato(candidato.id);
        });

        btnPreseleccionar?.addEventListener('click', (e) => {
            e.stopPropagation();
            preseleccionarCandidato(candidato.id);
        });

        btnAgendarCita?.addEventListener('click', (e) => {
            e.stopPropagation();
            agendarCita(candidato.id);
        });

        btnDescartar?.addEventListener('click', (e) => {
            e.stopPropagation();
            descartarCandidato(candidato.id);
        });

        return card;
    }

    // =============================================
    // UTILIDADES
    // =============================================
    function obtenerClaseEstado(estado) {
        switch(parseInt(estado)) {
            case 2: return 'preseleccionado';
            case 3: return 'remitido';
            case 4: return 'con-cita';
            default: return 'remitido';
        }
    }

    function formatearFecha(fecha) {
        const date = new Date(fecha);
        return date.toLocaleDateString('es-ES', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
    }

    function mostrarMensaje(mensaje, tipo = 'info') {
        console.log(`[${tipo.toUpperCase()}] ${mensaje}`);
        // TODO: Implementar toast/notificación visual
        alert(mensaje);
    }

    // =============================================
    // FILTROS
    // =============================================
    function aplicarFiltros() {
        const vacante = filtroVacante.value;
        const estado = filtroEstado.value;
        const busqueda = filtroBuscar.value.toLowerCase();

        candidatosFiltrados = candidatosData.filter(candidato => {
            let cumpleFiltros = true;

            if (vacante && candidato.codigo_vacante !== vacante) {
                cumpleFiltros = false;
            }

            if (estado && candidato.estado != estado) {
                cumpleFiltros = false;
            }

            if (busqueda && !candidato.nombre.toLowerCase().includes(busqueda)) {
                cumpleFiltros = false;
            }

            return cumpleFiltros;
        });

        paginaActual = 1;
        renderizarCandidatos();
        actualizarEstadisticas();
    }

    function limpiarFiltros() {
        filtroVacante.value = '';
        filtroEstado.value = '';
        filtroBuscar.value = '';
        
        // Resetear botones rápidos
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => {
            btn.classList.remove('active');
        });
        btnTodos.classList.add('active');
        
        aplicarFiltros();
    }

    // =============================================
    // ESTADÍSTICAS
    // =============================================
    function actualizarEstadisticas() {
        const total = candidatosData.length;
        const pendientes = candidatosData.filter(c => c.estado === 3).length;
        const preseleccionados = candidatosData.filter(c => c.estado === 2).length;
        const conCita = candidatosData.filter(c => c.estado === 4).length;

        statTotalRemitidos.textContent = total;
        statPendientes.textContent = pendientes;
        statPreseleccionados.textContent = preseleccionados;
        statConCita.textContent = conCita;
    }

    // =============================================
    // PAGINACIÓN
    // =============================================
    function renderizarPaginacion() {
        paginacionContainer.innerHTML = '';
        
        const totalPaginas = Math.ceil(candidatosFiltrados.length / itemsPorPagina);
        
        if (totalPaginas <= 1) return;

        // Botón anterior
        const btnPrev = document.createElement('button');
        btnPrev.innerHTML = '<i class="fas fa-chevron-left"></i>';
        btnPrev.disabled = paginaActual === 1;
        btnPrev.addEventListener('click', () => cambiarPagina(paginaActual - 1));
        paginacionContainer.appendChild(btnPrev);

        // Botones de páginas
        for (let i = 1; i <= totalPaginas; i++) {
            const btnPage = document.createElement('button');
            btnPage.textContent = i;
            if (i === paginaActual) {
                btnPage.classList.add('current-page');
            }
            btnPage.addEventListener('click', () => cambiarPagina(i));
            paginacionContainer.appendChild(btnPage);
        }

        // Botón siguiente
        const btnNext = document.createElement('button');
        btnNext.innerHTML = '<i class="fas fa-chevron-right"></i>';
        btnNext.disabled = paginaActual === totalPaginas;
        btnNext.addEventListener('click', () => cambiarPagina(paginaActual + 1));
        paginacionContainer.appendChild(btnNext);
    }

    function cambiarPagina(nuevaPagina) {
        paginaActual = nuevaPagina;
        renderizarCandidatos();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // =============================================
    // ACCIONES SOBRE CANDIDATOS
    // =============================================
    function verPerfilCandidato(id) {
        const candidato = candidatosData.find(c => c.id === id);
        if (!candidato) return;

        const modalBody = document.getElementById('modal_body_perfil');
        modalBody.innerHTML = `
            <div style="padding: 20px;">
                <h4 style="color: var(--color-primary); margin-bottom: 20px;">
                    <i class="fas fa-user-circle"></i> ${candidato.nombre}
                </h4>
                <p><strong>Email:</strong> ${candidato.email}</p>
                <p><strong>Teléfono:</strong> ${candidato.telefono}</p>
                <p><strong>Vacante:</strong> ${candidato.vacante}</p>
                <p><strong>Estado:</strong> ${candidato.estado_nombre}</p>
                <p><strong>Perfil Profesional:</strong></p>
                <p>${candidato.perfil}</p>
            </div>
        `;

        modalPerfil.style.display = 'flex';
    }

    async function preseleccionarCandidato(id) {
        const candidato = candidatosData.find(c => c.id === id);
        if (!candidato) return;

        if (confirm(`¿Desea preseleccionar a ${candidato.nombre}?`)) {
            try {
                // TODO: Llamada AJAX real
                candidato.estado = 2;
                candidato.estado_nombre = 'Preseleccionado';
                
                mostrarMensaje('Candidato preseleccionado correctamente', 'success');
                aplicarFiltros();
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error al preseleccionar candidato', 'error');
            }
        }
    }

    function agendarCita(id) {
        const candidato = candidatosData.find(c => c.id === id);
        if (!candidato) return;

        // Redirigir a vista de agendar citas
        window.location.href = `pattern.php?form=XXXX&candidato=${id}`;
    }

    async function descartarCandidato(id) {
        const candidato = candidatosData.find(c => c.id === id);
        if (!candidato) return;

        if (confirm(`¿Está seguro de descartar a ${candidato.nombre}?`)) {
            try {
                // TODO: Llamada AJAX real
                const index = candidatosData.findIndex(c => c.id === id);
                candidatosData.splice(index, 1);
                
                mostrarMensaje('Candidato descartado', 'success');
                aplicarFiltros();
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error al descartar candidato', 'error');
            }
        }
    }

    // =============================================
    // EXPORTAR A EXCEL
    // =============================================
    function exportarExcel() {
        mostrarMensaje('Funcionalidad de exportación en desarrollo', 'info');
        // TODO: Implementar exportación real
    }

    // =============================================
    // EVENT LISTENERS
    // =============================================
    
    // Filtros
    btnAplicarFiltros?.addEventListener('click', aplicarFiltros);
    btnLimpiarFiltros?.addEventListener('click', limpiarFiltros);
    filtroBuscar?.addEventListener('keyup', (e) => {
        if (e.key === 'Enter') aplicarFiltros();
    });

    // Botones rápidos
    btnTodos?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => {
            btn.classList.remove('active');
        });
        btnTodos.classList.add('active');
        filtroEstado.value = '';
        aplicarFiltros();
    });

    btnRemitidos?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => {
            btn.classList.remove('active');
        });
        btnRemitidos.classList.add('active');
        filtroEstado.value = '3';
        aplicarFiltros();
    });

    btnPreseleccionados?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => {
            btn.classList.remove('active');
        });
        btnPreseleccionados.classList.add('active');
        filtroEstado.value = '2';
        aplicarFiltros();
    });

    btnExportar?.addEventListener('click', exportarExcel);

    // Modales
    btnCerrarModal?.addEventListener('click', () => {
        modalPerfil.style.display = 'none';
    });

    btnCerrarModalConfirmacion?.addEventListener('click', () => {
        modalConfirmar.style.display = 'none';
    });

    // Cerrar modales con overlay
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', () => {
            modalPerfil.style.display = 'none';
            modalConfirmar.style.display = 'none';
        });
    });

    // Cerrar modales con ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            modalPerfil.style.display = 'none';
            modalConfirmar.style.display = 'none';
        }
    });

    // Inicializar componente de notificaciones
    if (typeof initNotifications === 'function') {
        initNotifications();
    }

    // =============================================
    // INICIALIZACIÓN
    // =============================================
    cargarDatosIniciales();
    
    console.log('✅ Módulo de Candidatos Remitidos inicializado');
});