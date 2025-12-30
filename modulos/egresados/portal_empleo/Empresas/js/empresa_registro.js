document.addEventListener('DOMContentLoaded', function () {

    const ajaxBaseUrl = 'modulos/egresados/portal_empleo/Empresas/ajax/';
    const usuarioSistemaGlobal = document.getElementById('usuario_sistema_global')?.value || 'ADMIN';

    const formRegistro = document.getElementById('formRegistroEmpresa');
    const btnRegistrar = document.getElementById('btn_registrar_empresa');
    
    const inputNit = document.getElementById('nit');
    const checkPolitica = document.getElementById("politica_tratamiento_aceptada");

    const modalNormas = document.getElementById("modalNormas");
    const linkNormas = document.querySelector(".link-normas");
    const cerrarModal = document.querySelector(".cerrar-modal");

    if (btnRegistrar) {
        btnRegistrar.disabled = true;
    }

    if (checkPolitica && btnRegistrar) {
        checkPolitica.addEventListener('change', function () {
            btnRegistrar.disabled = !this.checked;
        });
    }

    async function llamarAjaxPHP(scriptPHP, method = 'GET', data = null) {
        let url = ajaxBaseUrl + scriptPHP;
        const options = {
            method: method,
            headers: { 'Accept': 'application/json' },
        };

        if (data) {
            if (method === 'POST') {
                if (data instanceof FormData) {
                    options.body = data;
                } else {
                    const formData = new FormData();
                    for (const key in data) {
                        let value = data[key];
                        if (typeof value === 'boolean') value = value ? '1' : '0';
                        if (value !== null && value !== undefined) {
                            formData.append(key, value);
                        }
                    }
                    options.body = formData;
                }
            } else {
                const params = new URLSearchParams();
                for (const key in data) {
                    if (data[key] !== null && data[key] !== undefined && data[key] !== '') {
                        params.append(key, data[key]);
                    }
                }
                const queryString = params.toString();
                if (queryString) { url += `?${queryString}`; }
            }
        }

        try {
            const response = await fetch(url, options);
            const responseText = await response.text();
            let jsonData = null;

            try {
                jsonData = JSON.parse(responseText);
            } catch (e) {
                console.error(responseText);
                throw new Error('Respuesta inesperada del servidor.');
            }

            if (!response.ok) {
                let errorMsg = jsonData.message || `Error ${response.status}`;
                if (jsonData.errors) errorMsg += " Detalles: " + JSON.stringify(jsonData.errors);
                throw new Error(errorMsg);
            }
            return jsonData;

        } catch (error) {
            console.error(error);
            throw error;
        }
    }

    function mostrarMensaje(mensaje, tipo = 'success') {
        alert(mensaje);
    }
    
    function mostrarError(mensaje) { 
        mostrarMensaje(mensaje, 'error'); 
    }

    function llenarSelect(selectElement, data, valorSeleccionado = null, limpiarPrimero = true, textField = 'nombre', valueField = 'codigo') {
        const select = (typeof selectElement === 'string') ? document.getElementById(selectElement) : selectElement;
        if (!select) return;

        const primeraOpcionHtml = select.options[0] ? select.options[0].outerHTML : '<option value="">Seleccione...</option>';

        if (limpiarPrimero) {
            select.innerHTML = '';
            if (primeraOpcionHtml.includes('value=""')) {
                select.insertAdjacentHTML('afterbegin', primeraOpcionHtml);
            }
        }

        if (data && data.length > 0) {
            data.forEach(item => {
                const text = item[textField] || item.nombre || item.descripcion || '';
                const value = item[valueField] || item.codigo || ''; 
                
                const option = document.createElement('option');
                option.value = value;
                option.textContent = text;
                
                if (valorSeleccionado && value == valorSeleccionado) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
        }
    }

    async function cargarCatalogoDependiente(catalogoNombre, filtro = {}, selectTargetId) {
         const selectTarget = document.getElementById(selectTargetId);
         if (!selectTarget) return;
         
         llenarSelect(selectTarget, [], null, true); 
         
         const filterKey = Object.keys(filtro)[0];
         if (!filterKey || !filtro[filterKey]) return; 

         try {
             const result = await llamarAjaxPHP('cargar_catalogo.php', 'GET', { catalogo: catalogoNombre, ...filtro });
             
             if (result && result.resultado === 1 && result.data) {
                 llenarSelect(selectTarget, result.data, null, false, 'nombre', 'codigo');
                 selectTarget.dispatchEvent(new Event('change'));
             }
         } catch (error) { 
            console.error(error); 
         }
    }

    if (inputNit) {
        inputNit.addEventListener('blur', function() {
            let nit = this.value.trim().replace(/[^0-9-]/g, '');
            
            let nitBase = nit;
            let dvUsuario = null;

            if (nit.includes('-')) {
                const partes = nit.split('-');
                nitBase = partes[0];
                dvUsuario = partes[1];
            }

            if (nitBase.length > 0) {
                const dvCalculado = calcularDigitoVerificacion(nitBase);
                
                if (dvUsuario !== null && dvUsuario !== "") {
                    if (parseInt(dvUsuario) !== dvCalculado) {
                        alert(`Dígito de verificación incorrecto. Se ajustará a: ${dvCalculado}`);
                        this.value = `${nitBase}-${dvCalculado}`;
                        this.style.borderColor = 'orange';
                    } else {
                        this.style.borderColor = 'green';
                    }
                } else {
                    this.value = `${nitBase}-${dvCalculado}`;
                    this.style.borderColor = 'green';
                }
            }
        });
    }

    function calcularDigitoVerificacion(myNit) {
        let vpri, x, y, z;
        myNit = myNit.replace(/\D/g, ""); 
        
        if (isNaN(myNit)) return "";
        
        vpri = [3, 7, 13, 17, 19, 23, 29, 37, 41, 43, 47, 53, 59, 67, 71];
        x = 0; z = myNit.length;
        
        for(let i = 0; i < z; i++) { 
            y = (myNit.substr(i, 1)); 
            x += (y * vpri[z-1-i]); 
        } 
        
        y = x % 11; 
        return (y > 1) ? 11 - y : y;
    }

    async function cargarTodosLosCatalogos() {
        try {
            const results = await Promise.all([
                llamarAjaxPHP('cargar_catalogo.php', 'GET', { catalogo: 'paises' }),
                llamarAjaxPHP('cargar_catalogo.php', 'GET', { catalogo: 'tipo_documento' }),
                llamarAjaxPHP('cargar_catalogo.php', 'GET', { catalogo: 'sector_economico' })
            ]);

            llenarSelect('codigo_pais_empresa', results[0]?.data ?? [], null, true, 'nombre', 'codigo_pais');
            llenarSelect('codigo_tipo_documento', results[1]?.data ?? []);
            llenarSelect('codigo_sector_produccion', results[2]?.data ?? []);

        } catch (error) {
            console.error(error);
            mostrarError(`Error de conexión al cargar listas.`);
        }
    }

    if (formRegistro) {
        formRegistro.addEventListener('submit', async function(e) {
            e.preventDefault();
            btnRegistrar.disabled = true;
            btnRegistrar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';

            try {
                const formData = new FormData(formRegistro);
                formData.set('usuario_sistema', usuarioSistemaGlobal);
                formData.set('politica_tratamiento_aceptada', checkPolitica?.checked ? '1' : '0');

                const resultado = await llamarAjaxPHP('registrar_empresa.php', 'POST', formData);

                if (resultado && resultado.resultado === 1) {
                    mostrarMensaje('¡Registro Exitoso! Su empresa está pendiente de validación.');
                    formRegistro.reset();
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    mostrarError(resultado.message || 'No se pudo registrar.');
                }

            } catch (error) {
                mostrarError(error.message);
            } finally {
                btnRegistrar.disabled = false;
                btnRegistrar.innerHTML = '<i class="fas fa-save"></i> Registrar Empresa';
            }
        });
    }

    function mostrarModalNormas() { if (modalNormas) modalNormas.style.display = "block"; }
    function cerrarModalNormas() { if (modalNormas) modalNormas.style.display = "none"; }

    if (linkNormas) {
        linkNormas.addEventListener("click", (e) => { e.preventDefault(); mostrarModalNormas(); });
    }
    if (cerrarModal) {
        cerrarModal.addEventListener("click", cerrarModalNormas);
    }
    window.addEventListener("click", (e) => { if (e.target === modalNormas) cerrarModalNormas(); });

    function setupCascadingSelects() {
        const selectPais = document.getElementById('codigo_pais_empresa');
        const selectDepto = document.getElementById('codigo_departamento_empresa');
        const selectMuni = document.getElementById('codigo_municipio_empresa');

        if (selectPais) {
            selectPais.addEventListener('change', function() {
                const paisId = this.value;
                
                llenarSelect(selectDepto, [], null, true);
                llenarSelect(selectMuni, [], null, true);

                if (paisId) {
                    cargarCatalogoDependiente('departamentos', { codigo_pais: paisId }, 'codigo_departamento_empresa');
                }
            });
        }

        if (selectDepto) {
            selectDepto.addEventListener('change', function() {
                const deptoId = this.value;
                
                llenarSelect(selectMuni, [], null, true);

                if (deptoId) {
                    cargarCatalogoDependiente('municipios', { codigo_departamento: deptoId }, 'codigo_municipio_empresa');
                }
            });
        }
    }

    setupCascadingSelects();
    cargarTodosLosCatalogos();
});