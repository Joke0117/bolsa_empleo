document.addEventListener('DOMContentLoaded', function() {
    const ajaxBaseUrl = 'modulos/egresados/portal_empleo/Empleo/ajax/';
    const usuarioSistemaGlobal = document.getElementById('usuario_sistema_global')?.value;

    const tablaCuerpo = document.querySelector('#tablaEmpresasPendientes tbody');
    const mensajeCargando = document.getElementById('mensaje_cargando');
    const mensajeVacio = document.getElementById('mensaje_vacio');
    const tabla = document.getElementById('tablaEmpresasPendientes');

    async function llamarAjaxPHP(scriptPHP, method = 'GET', data = null) {
        let url = ajaxBaseUrl + scriptPHP;
        const options = {
            method: method
        };

        if (data && method === 'POST') {
            const formData = new FormData();
            for (const key in data) formData.append(key, data[key]);
            options.body = formData;
        }

        try {
            const response = await fetch(url, options);
            const res = await response.json();
            return res;
        } catch (error) {
            console.error(error);
            return {
                resultado: 0,
                message: "Error de conexión"
            };
        }
    }

    async function cargarEmpresas() {
        mensajeCargando.style.display = 'block';
        tabla.style.display = 'none';
        mensajeVacio.style.display = 'none';
        tablaCuerpo.innerHTML = '';

        const res = await llamarAjaxPHP('listar_empresas_pendientes.php');

        mensajeCargando.style.display = 'none';

        if (res.resultado === 1 && res.data && res.data.length > 0) {
            tabla.style.display = 'table';
            res.data.forEach(emp => {
                const fila = document.createElement('tr');

                const linkRut = emp.url_rut ?
                    `<a href="storage/${emp.url_rut}" target="_blank" class="btn-pdf"><i class="fas fa-file-pdf"></i> RUT</a>` :
                    '<span class="text-muted">No adjunto</span>';

                const linkCamara = emp.url_camara_comercio ?
                    `<a href="storage/${emp.url_camara_comercio}" target="_blank" class="btn-pdf"><i class="fas fa-file-pdf"></i> Cámara</a>` :
                    '<span class="text-muted">No adjunto</span>';

                fila.innerHTML = `
                    <td><strong>${emp.nit}</strong></td>
                    <td>${emp.nombre}</td>
                    <td>${emp.fecha_sistema}</td>
                    <td>${linkRut}<br>${linkCamara}</td>
                    <td style="text-align: center;">
                        <a href="https://www.rues.org.co/" target="_blank" class="btn-rues" title="Ir a RUES.org.co">
                            Consultar NIT ↗
                        </a>
                    </td>
                    <td>
                        <div class="acciones-btn">
                            <button class="button_blue" onclick="gestionarEmpresa(${emp.codigo_empresa}, 'ACTIVO')">Aprobar</button>
                            <button class="button_red" onclick="gestionarEmpresa(${emp.codigo_empresa}, 'RECHAZADO')">Rechazar</button>
                        </div>
                    </td>
                `;
                tablaCuerpo.appendChild(fila);
            });
        } else {
            mensajeVacio.style.display = 'block';
            mensajeVacio.innerText = res.message || 'No hay empresas pendientes.';
        }
    }

    window.gestionarEmpresa = async function(idEmpresa, nuevoEstado) {
        if (!confirm(`¿Confirmas que deseas marcar esta empresa como ${nuevoEstado}?`)) return;

        const datos = {
            codigo_empresa: idEmpresa,
            nuevo_estado: nuevoEstado,
            usuario_sistema: usuarioSistemaGlobal
        };

        const res = await llamarAjaxPHP('validar_empresa.php', 'POST', datos);

        if (res.resultado === 1) {
            alert(res.message);
            cargarEmpresas();
        } else {
            alert("Error: " + res.message);
        }
    };

    cargarEmpresas();
});