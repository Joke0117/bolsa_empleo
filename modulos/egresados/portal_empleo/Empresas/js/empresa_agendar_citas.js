/* ========================================
   AGENDAR CITAS - JavaScript Inicial
   Funcionalidad básica con FullCalendar
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
    // =============================================
    // VARIABLES GLOBALES
    // =============================================
    const codigoEmpresa = document.getElementById('codigo_empresa_global')?.value;
    const usuarioSistema = document.getElementById('usuario_sistema_global')?.value;
    const ajaxBaseUrl = 'modulos/egresados/portal_empleo/Empresas/ajax/';
    
    let candidatosData = [];
    let citasData = [];
    let calendarInstance = null;
    let candidatoSeleccionado = null;

    // Referencias DOM
    const listaCandidatos = document.getElementById('lista_candidatos');
    const mensajeCargandoCandidatos = document.getElementById('mensaje_cargando_candidatos');
    const mensajeVacioCandidatos = document.getElementById('mensaje_vacio_candidatos');
    const calendarioContainer = document.getElementById('calendario_citas');
    const formularioCita = document.getElementById('formulario_cita');
    const formAgendarCita = document.getElementById('form_agendar_cita');
    const infoCitaContainer = document.getElementById('info_cita_container');
    const infoCitaBody = document.getElementById('info_cita_body');
    
    // Estadísticas
    const statPreseleccionados = document.getElementById('stat_preseleccionados');
    const statCitasPendientes = document.getElementById('stat_citas_pendientes');
    const statCitasConfirmadas = document.getElementById('stat_citas_confirmadas');
    const statCitasCanceladas = document.getElementById('stat_citas_canceladas');
    
    // Filtros
    const filtroVacanteCita = document.getElementById('filtro_vacante_cita');
    const filtroBuscarCandidato = document.getElementById('filtro_buscar_candidato');
    const btnFiltrarCandidatos = document.getElementById('btn_filtrar_candidatos');
    const btnLimpiarFiltrosCita = document.getElementById('btn_limpiar_filtros_cita');
    
    // Botones rápidos
    const btnTodos = document.getElementById('btn_todos');
    const btnSinCita = document.getElementById('btn_sin_cita');
    const btnConCita = document.getElementById('btn_con_cita');
    
    // Formulario
    const candidatoId = document.getElementById('candidato_id');
    const postulacionId = document.getElementById('postulacion_id');
    const candidatoNombre = document.getElementById('candidato_nombre');
    const citaFecha = document.getElementById('cita_fecha');
    const citaHora = document.getElementById('cita_hora');
    const citaModalidad = document.getElementById('cita_modalidad');
    const citaLugar = document.getElementById('cita_lugar');
    const citaNotas = document.getElementById('cita_notas');
    const btnCancelarCita = document.getElementById('btn_cancelar_cita');

    // =============================================
    // VALIDACIÓN INICIAL
    // =============================================
    if (!codigoEmpresa || !usuarioSistema) {
        console.error('Error: Faltan códigos de sesión');
        alert('Error: Información de sesión no disponible');
        return;
    }

    // =============================================
    // CARGAR DATOS INICIALES
    // =============================================
    async function cargarDatosIniciales() {
        try {
            mensajeCargandoCandidatos.style.display = 'block';
            listaCandidatos.style.display = 'none';

            // Simular datos
            await simularCargaDatos();
            await cargarVacantes();
            
            renderizarCandidatos();
            inicializarCalendario();
            actualizarEstadisticas();
            
        } catch (error) {
            console.error('Error cargando datos:', error);
            alert('Error al cargar datos');
        }
    }

    // =============================================
    // SIMULAR DATOS
    // =============================================
    async function simularCargaDatos() {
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
                        fecha_preseleccion: '2024-01-15',
                        tiene_cita: false,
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
                        fecha_preseleccion: '2024-01-14',
                        tiene_cita: true,
                        cita_fecha: '2024-01-20',
                        cita_hora: '10:00',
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
                        fecha_preseleccion: '2024-01-13',
                        tiene_cita: false,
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
                        fecha_preseleccion: '2024-01-12',
                        tiene_cita: true,
                        cita_fecha: '2024-01-22',
                        cita_hora: '15:00',
                        email: 'ana.gonzalez@email.com',
                        telefono: '315-456-7890'
                    }
                ];

                citasData = [
                    {
                        id: 1,
                        candidato_id: 2,
                        candidato_nombre: 'María Fernanda López Martínez',
                        fecha: '2024-01-20',
                        hora: '10:00',
                        modalidad: 'virtual',
                        lugar: 'https://meet.google.com/abc-defg-hij',
                        estado: 'confirmada',
                        notas: 'Revisar portafolio de proyectos'
                    },
                    {
                        id: 2,
                        candidato_id: 4,
                        candidato_nombre: 'Ana María González Torres',
                        fecha: '2024-01-22',
                        hora: '15:00',
                        modalidad: 'presencial',
                        lugar: 'Oficina principal, Sala de reuniones 2',
                        estado: 'pendiente',
                        notas: 'Traer portafolio impreso'
                    }
                ];

                resolve();
            }, 800);
        });
    }

    // =============================================
    // CARGAR VACANTES
    // =============================================
    async function cargarVacantes() {
        const vacantes = [
            { id: 'VAC001', nombre: 'Desarrollador Full Stack' },
            { id: 'VAC002', nombre: 'Analista de Datos' },
            { id: 'VAC003', nombre: 'Diseñadora UX/UI' }
        ];

        vacantes.forEach(vac => {
            const option = document.createElement('option');
            option.value = vac.id;
            option.textContent = vac.nombre;
            filtroVacanteCita.appendChild(option);
        });
    }

    // =============================================
    // RENDERIZAR CANDIDATOS
    // =============================================
    function renderizarCandidatos() {
        listaCandidatos.innerHTML = '';
        mensajeCargandoCandidatos.style.display = 'none';

        if (candidatosData.length === 0) {
            mensajeVacioCandidatos.style.display = 'block';
            return;
        }

        listaCandidatos.style.display = 'flex';
        mensajeVacioCandidatos.style.display = 'none';

        candidatosData.forEach(candidato => {
            const card = crearTarjetaCandidato(candidato);
            listaCandidatos.appendChild(card);
        });
    }

    // =============================================
    // CREAR TARJETA DE CANDIDATO
    // =============================================
    function crearTarjetaCandidato(candidato) {
        const card = document.createElement('div');
        card.className = `candidato-card ${candidato.tiene_cita ? 'con-cita' : 'sin-cita'}`;
        card.dataset.id = candidato.id;

        card.innerHTML = `
            <div class="candidato-header">
                <h4 class="candidato-nombre">${candidato.nombre}</h4>
                <span class="candidato-estado ${candidato.tiene_cita ? 'con-cita' : 'sin-cita'}">
                    ${candidato.tiene_cita ? 'Con Cita' : 'Sin Cita'}
                </span>
            </div>
            
            <p class="candidato-vacante">${candidato.vacante}</p>
            
            <div class="candidato-info">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>${candidato.email}</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>${candidato.telefono}</span>
                </div>
                ${candidato.tiene_cita ? `
                    <div class="info-item">
                        <i class="fas fa-calendar-check"></i>
                        <span>${formatearFecha(candidato.cita_fecha)} - ${candidato.cita_hora}</span>
                    </div>
                ` : ''}
            </div>
            
            <div class="candidato-actions">
                ${!candidato.tiene_cita ? `
                    <button class="btn-green btn-agendar" data-id="${candidato.id}">
                        <i class="fas fa-calendar-plus"></i> Agendar Cita
                    </button>
                ` : `
                    <button class="btn-blue btn-ver-cita" data-id="${candidato.id}">
                        <i class="fas fa-info-circle"></i> Ver Cita
                    </button>
                `}
            </div>
        `;

        // Event listeners
        const btnAgendar = card.querySelector('.btn-agendar');
        const btnVerCita = card.querySelector('.btn-ver-cita');

        btnAgendar?.addEventListener('click', () => {
            candidatoSeleccionado = candidato;
            mostrarFormularioCita(candidato);
        });

        btnVerCita?.addEventListener('click', () => {
            const cita = citasData.find(c => c.candidato_id === candidato.id);
            if (cita) mostrarInfoCita(cita);
        });

        return card;
    }

    // =============================================
    // INICIALIZAR CALENDARIO
    // =============================================
    function inicializarCalendario() {
        if (!window.FullCalendar) {
            console.error('FullCalendar no está cargado');
            return;
        }

        calendarInstance = new FullCalendar.Calendar(calendarioContainer, {
            locale: 'es',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                list: 'Lista'
            },
            height: 'auto',
            events: convertirCitasAEventos(),
            eventClick: function(info) {
                const citaId = parseInt(info.event.id);
                const cita = citasData.find(c => c.id === citaId);
                if (cita) mostrarInfoCita(cita);
            },
            dateClick: function(info) {
                // Opcional: Prellenar fecha al hacer click en el calendario
                citaFecha.value = info.dateStr;
            }
        });

        calendarInstance.render();
        console.log('✅ Calendario inicializado');
    }

    // =============================================
    // CONVERTIR CITAS A EVENTOS
    // =============================================
    function convertirCitasAEventos() {
        return citasData.map(cita => ({
            id: cita.id,
            title: cita.candidato_nombre,
            start: `${cita.fecha}T${cita.hora}`,
            backgroundColor: cita.estado === 'confirmada' ? '#10b981' : '#f59e0b',
            borderColor: cita.estado === 'confirmada' ? '#059669' : '#d97706',
            extendedProps: {
                modalidad: cita.modalidad,
                lugar: cita.lugar,
                estado: cita.estado,
                notas: cita.notas
            }
        }));
    }

    // =============================================
    // MOSTRAR FORMULARIO DE CITA
    // =============================================
    function mostrarFormularioCita(candidato) {
        candidatoId.value = candidato.id;
        postulacionId.value = candidato.codigo_postulacion;
        candidatoNombre.value = candidato.nombre;
        
        // Limpiar formulario
        citaFecha.value = '';
        citaHora.value = '';
        citaModalidad.value = '';
        citaLugar.value = '';
        citaNotas.value = '';
        
        // Mostrar formulario
        formularioCita.style.display = 'block';
        infoCitaContainer.style.display = 'none';
        
        // Scroll suave al formulario
        formularioCita.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // =============================================
    // MOSTRAR INFO DE CITA
    // =============================================
    function mostrarInfoCita(cita) {
        infoCitaBody.innerHTML = `
            <div class="detalle-cita">
                <h4><i class="fas fa-user"></i> ${cita.candidato_nombre}</h4>
                
                <p>
                    <i class="fas fa-calendar"></i>
                    <strong>Fecha:</strong>
                    <span>${formatearFecha(cita.fecha)} a las ${cita.hora}</span>
                </p>
                
                <p>
                    <i class="fas fa-video"></i>
                    <strong>Modalidad:</strong>
                    <span>${cita.modalidad === 'virtual' ? 'Virtual' : 'Presencial'}</span>
                </p>
                
                <p>
                    <i class="fas fa-map-marker-alt"></i>
                    <strong>Lugar:</strong>
                    <span>${cita.lugar}</span>
                </p>
                
                ${cita.notas ? `
                    <p>
                        <i class="fas fa-sticky-note"></i>
                        <strong>Notas:</strong>
                        <span>${cita.notas}</span>
                    </p>
                ` : ''}
                
                <p>
                    <i class="fas fa-info-circle"></i>
                    <strong>Estado:</strong>
                    <span class="badge badge-${cita.estado}">${cita.estado === 'confirmada' ? 'Confirmada' : 'Pendiente'}</span>
                </p>
                
                <div class="acciones-cita">
                    <button class="btn-yellow btn-editar-cita" data-id="${cita.id}">
                        <i class="fas fa-edit"></i> Editar Cita
                    </button>
                    <button class="btn-red btn-cancelar-cita-existente" data-id="${cita.id}">
                        <i class="fas fa-times"></i> Cancelar Cita
                    </button>
                </div>
            </div>
        `;
        
        formularioCita.style.display = 'none';
        infoCitaContainer.style.display = 'block';
        
        // Event listeners para botones
        const btnEditar = infoCitaBody.querySelector('.btn-editar-cita');
        const btnCancelar = infoCitaBody.querySelector('.btn-cancelar-cita-existente');
        
        btnEditar?.addEventListener('click', () => editarCita(cita.id));
        btnCancelar?.addEventListener('click', () => cancelarCita(cita.id));
    }

    // =============================================
    // GUARDAR CITA
    // =============================================
    formAgendarCita?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const nuevaCita = {
            id: citasData.length + 1,
            candidato_id: parseInt(candidatoId.value),
            candidato_nombre: candidatoNombre.value,
            fecha: citaFecha.value,
            hora: citaHora.value,
            modalidad: citaModalidad.value,
            lugar: citaLugar.value,
            estado: 'pendiente',
            notas: citaNotas.value
        };
        
        try {
            // TODO: Llamada AJAX real
            citasData.push(nuevaCita);
            
            // Actualizar candidato
            const candidato = candidatosData.find(c => c.id === nuevaCita.candidato_id);
            if (candidato) {
                candidato.tiene_cita = true;
                candidato.cita_fecha = nuevaCita.fecha;
                candidato.cita_hora = nuevaCita.hora;
            }
            
            // Actualizar calendario
            calendarInstance.removeAllEvents();
            calendarInstance.addEventSource(convertirCitasAEventos());
            
            // Actualizar lista de candidatos
            renderizarCandidatos();
            actualizarEstadisticas();
            
            // Ocultar formulario
            formularioCita.style.display = 'none';
            
            alert('✅ Cita agendada exitosamente');
            
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Error al agendar cita');
        }
    });

    // =============================================
    // CANCELAR FORMULARIO
    // =============================================
    btnCancelarCita?.addEventListener('click', () => {
        formularioCita.style.display = 'none';
        infoCitaContainer.style.display = 'block';
        infoCitaBody.innerHTML = '<p class="empty-message">Seleccione una cita del calendario para ver los detalles.</p>';
    });

    // =============================================
    // EDITAR/CANCELAR CITA
    // =============================================
    function editarCita(citaId) {
        alert('Funcionalidad de edición en desarrollo');
        // TODO: Implementar edición
    }

    function cancelarCita(citaId) {
        if (confirm('¿Está seguro de cancelar esta cita?')) {
            // TODO: Llamada AJAX real
            const index = citasData.findIndex(c => c.id === citaId);
            if (index !== -1) {
                const cita = citasData[index];
                
                // Actualizar candidato
                const candidato = candidatosData.find(c => c.id === cita.candidato_id);
                if (candidato) {
                    candidato.tiene_cita = false;
                    delete candidato.cita_fecha;
                    delete candidato.cita_hora;
                }
                
                citasData.splice(index, 1);
                
                // Actualizar interfaz
                calendarInstance.removeAllEvents();
                calendarInstance.addEventSource(convertirCitasAEventos());
                renderizarCandidatos();
                actualizarEstadisticas();
                
                infoCitaContainer.style.display = 'block';
                infoCitaBody.innerHTML = '<p class="empty-message">Cita cancelada. Seleccione otra cita del calendario.</p>';
                
                alert('✅ Cita cancelada exitosamente');
            }
        }
    }

    // =============================================
    // ESTADÍSTICAS
    // =============================================
    function actualizarEstadisticas() {
        const preseleccionados = candidatosData.length;
        const pendientes = citasData.filter(c => c.estado === 'pendiente').length;
        const confirmadas = citasData.filter(c => c.estado === 'confirmada').length;
        const canceladas = 0; // TODO: Implementar estado cancelado
        
        statPreseleccionados.textContent = preseleccionados;
        statCitasPendientes.textContent = pendientes;
        statCitasConfirmadas.textContent = confirmadas;
        statCitasCanceladas.textContent = canceladas;
    }

    // =============================================
    // FILTROS
    // =============================================
    btnFiltrarCandidatos?.addEventListener('click', aplicarFiltros);
    btnLimpiarFiltrosCita?.addEventListener('click', limpiarFiltros);

    function aplicarFiltros() {
        const vacante = filtroVacanteCita.value;
        const busqueda = filtroBuscarCandidato.value.toLowerCase();
        
        // Aquí iría la lógica de filtrado
        // Por ahora solo renderiza todos
        renderizarCandidatos();
    }

    function limpiarFiltros() {
        filtroVacanteCita.value = '';
        filtroBuscarCandidato.value = '';
        renderizarCandidatos();
    }

    // Botones rápidos
    btnTodos?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => btn.classList.remove('active'));
        btnTodos.classList.add('active');
        renderizarCandidatos();
    });

    btnSinCita?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => btn.classList.remove('active'));
        btnSinCita.classList.add('active');
        // TODO: Filtrar solo sin cita
    });

    btnConCita?.addEventListener('click', () => {
        document.querySelectorAll('.filtros-rapidos .btn-sm').forEach(btn => btn.classList.remove('active'));
        btnConCita.classList.add('active');
        // TODO: Filtrar solo con cita
    });

    // =============================================
    // UTILIDADES
    // =============================================
    function formatearFecha(fecha) {
        const date = new Date(fecha);
        return date.toLocaleDateString('es-ES', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
    }

    // =============================================
    // INICIALIZAR NOTIFICACIONES
    // =============================================
    if (typeof initNotifications === 'function') {
        initNotifications();
    }

    // =============================================
    // INICIALIZACIÓN
    // =============================================
    cargarDatosIniciales();
    
    console.log('✅ Módulo de Agendar Citas inicializado');
});