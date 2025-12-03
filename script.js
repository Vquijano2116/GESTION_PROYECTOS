// Configuración de la URL de la API
const API_URL = 'http://localhost/gestion_proyectos/';

// Función para mostrar mensajes
function mostrarMensaje(mensaje, tipo) {
    const div = document.getElementById('mensaje');
    div.textContent = mensaje;
    div.className = `alert alert-${tipo}`;
    div.classList.remove('hidden');
    setTimeout(() => div.classList.add('hidden'), 4000);
}

// Función para mostrar secciones
function mostrarSeccion(seccion) {
    console.log('Mostrando sección:', seccion);
    
    // Ocultar menú principal
    document.getElementById('menuPrincipal').classList.add('hidden');
    
    // Ocultar todas las secciones
    document.querySelectorAll('[id^="seccion"]').forEach(el => {
        el.classList.add('hidden');
    });
    
    // Mostrar la sección seleccionada
    const seccionId = 'seccion' + seccion.charAt(0).toUpperCase() + seccion.slice(1);
    const elemento = document.getElementById(seccionId);
    
    if (elemento) {
        elemento.classList.remove('hidden');
        
        // Cargar datos según la sección
        if (seccion === 'clientes') cargarClientes();
        if (seccion === 'proyectos') cargarProyectos();
        if (seccion === 'colaboradores') cargarColaboradores();
        if (seccion === 'pagos') cargarPagos();
    } else {
        console.error('No se encontró la sección:', seccionId);
    }
}

// Función para volver al menú
function volverMenu() {
    console.log('Volviendo al menú');
    
    // Ocultar todas las secciones
    document.querySelectorAll('[id^="seccion"]').forEach(el => {
        el.classList.add('hidden');
    });
    
    // Mostrar menú principal
    document.getElementById('menuPrincipal').classList.remove('hidden');
}

// ==================== FUNCIONES PARA CLIENTES ====================

async function guardarCliente() {
    const data = {
        codigo_cliente: document.getElementById('codigo_cliente').value.trim(),
        razon_social: document.getElementById('razon_social').value.trim(),
        telefono: document.getElementById('telefono_cliente').value.trim(),
        domicilio: document.getElementById('domicilio_cliente').value.trim()
    };

    // Validación
    if (!data.codigo_cliente || !data.razon_social || !data.telefono || !data.domicilio) {
        mostrarMensaje('Por favor complete todos los campos', 'error');
        return;
    }

    try {
        console.log('Enviando cliente:', data);
        
        const response = await fetch(API_URL + 'clientes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        console.log('Respuesta del servidor:', result);
        
        mostrarMensaje(
            result.message || 'Cliente guardado exitosamente', 
            result.success ? 'success' : 'error'
        );
        
        if (result.success) {
            // Limpiar formulario
            document.getElementById('codigo_cliente').value = '';
            document.getElementById('razon_social').value = '';
            document.getElementById('telefono_cliente').value = '';
            document.getElementById('domicilio_cliente').value = '';
            
            // Recargar tabla
            cargarClientes();
        }
    } catch (error) {
        console.error('Error al guardar cliente:', error);
        mostrarMensaje('Error de conexión. Verifique que XAMPP esté ejecutándose.', 'error');
    }
}

async function cargarClientes() {
    try {
        console.log('Cargando clientes...');
        
        const response = await fetch(API_URL + 'clientes.php');
        const result = await response.json();
        
        console.log('Clientes recibidos:', result);
        
        if (result.data && result.data.length > 0) {
            let html = '<table><thead><tr><th>Código</th><th>Razón Social</th><th>Teléfono</th><th>Domicilio</th></tr></thead><tbody>';
            
            result.data.forEach(c => {
                html += `<tr>
                    <td>${c.codigo_cliente}</td>
                    <td>${c.razon_social}</td>
                    <td>${c.telefono}</td>
                    <td>${c.domicilio}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            document.getElementById('tablaClientes').innerHTML = html;
        } else {
            document.getElementById('tablaClientes').innerHTML = 
                '<div class="empty-state">No hay clientes registrados</div>';
        }
    } catch (error) {
        console.error('Error al cargar clientes:', error);
        document.getElementById('tablaClientes').innerHTML = 
            '<div class="empty-state">Error al cargar datos. Verifique la conexión.</div>';
    }
}

// ==================== FUNCIONES PARA PROYECTOS ====================

async function guardarProyecto() {
    const data = {
        codigo: document.getElementById('codigo_proyecto').value.trim(),
        codigo_cliente: document.getElementById('codigo_cliente_proyecto').value.trim(),
        descripcion: document.getElementById('descripcion_proyecto').value.trim(),
        cuantia: document.getElementById('cuantia').value,
        fecha_inicio: document.getElementById('fecha_inicio').value,
        fecha_fin: document.getElementById('fecha_fin').value
    };

    // Validación
    if (!data.codigo || !data.codigo_cliente || !data.descripcion || !data.cuantia || !data.fecha_inicio) {
        mostrarMensaje('Por favor complete los campos obligatorios', 'error');
        return;
    }

    try {
        console.log('Enviando proyecto:', data);
        
        const response = await fetch(API_URL + 'proyectos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        console.log('Respuesta del servidor:', result);
        
        mostrarMensaje(
            result.message || 'Proyecto guardado exitosamente', 
            result.success ? 'success' : 'error'
        );
        
        if (result.success) {
            // Limpiar formulario
            document.getElementById('codigo_proyecto').value = '';
            document.getElementById('codigo_cliente_proyecto').value = '';
            document.getElementById('descripcion_proyecto').value = '';
            document.getElementById('cuantia').value = '';
            document.getElementById('fecha_inicio').value = '';
            document.getElementById('fecha_fin').value = '';
            
            // Recargar tabla
            cargarProyectos();
        }
    } catch (error) {
        console.error('Error al guardar proyecto:', error);
        mostrarMensaje('Error de conexión. Verifique que XAMPP esté ejecutándose.', 'error');
    }
}

async function cargarProyectos() {
    try {
        console.log('Cargando proyectos...');
        
        const response = await fetch(API_URL + 'proyectos.php');
        const result = await response.json();
        
        console.log('Proyectos recibidos:', result);
        
        if (result.data && result.data.length > 0) {
            let html = '<table><thead><tr><th>Código</th><th>Cliente</th><th>Descripción</th><th>Cuantía</th><th>Inicio</th><th>Fin</th></tr></thead><tbody>';
            
            result.data.forEach(p => {
                html += `<tr>
                    <td>${p.codigo}</td>
                    <td>${p.razon_social}</td>
                    <td>${p.descripcion}</td>
                    <td>$${parseFloat(p.cuantia).toFixed(2)}</td>
                    <td>${p.fecha_inicio}</td>
                    <td>${p.fecha_fin || 'En curso'}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            document.getElementById('tablaProyectos').innerHTML = html;
        } else {
            document.getElementById('tablaProyectos').innerHTML = 
                '<div class="empty-state">No hay proyectos registrados</div>';
        }
    } catch (error) {
        console.error('Error al cargar proyectos:', error);
        document.getElementById('tablaProyectos').innerHTML = 
            '<div class="empty-state">Error al cargar datos. Verifique la conexión.</div>';
    }
}

// ==================== FUNCIONES PARA COLABORADORES ====================

async function guardarColaborador() {
    const data = {
        nif: document.getElementById('nif').value.trim(),
        nombre: document.getElementById('nombre').value.trim(),
        domicilio: document.getElementById('domicilio_colaborador').value.trim(),
        telefono: document.getElementById('telefono_colaborador').value.trim(),
        banco: document.getElementById('banco').value.trim(),
        num_cuenta: document.getElementById('num_cuenta').value.trim()
    };

    // Validación
    if (!data.nif || !data.nombre || !data.domicilio || !data.telefono || !data.banco || !data.num_cuenta) {
        mostrarMensaje('Por favor complete todos los campos', 'error');
        return;
    }

    try {
        console.log('Enviando colaborador:', data);
        
        const response = await fetch(API_URL + 'colaboradores.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        console.log('Respuesta del servidor:', result);
        
        mostrarMensaje(
            result.message || 'Colaborador guardado exitosamente', 
            result.success ? 'success' : 'error'
        );
        
        if (result.success) {
            // Limpiar formulario
            document.getElementById('nif').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('domicilio_colaborador').value = '';
            document.getElementById('telefono_colaborador').value = '';
            document.getElementById('banco').value = '';
            document.getElementById('num_cuenta').value = '';
            
            // Recargar tabla
            cargarColaboradores();
        }
    } catch (error) {
        console.error('Error al guardar colaborador:', error);
        mostrarMensaje('Error de conexión. Verifique que XAMPP esté ejecutándose.', 'error');
    }
}

async function cargarColaboradores() {
    try {
        console.log('Cargando colaboradores...');
        
        const response = await fetch(API_URL + 'colaboradores.php');
        const result = await response.json();
        
        console.log('Colaboradores recibidos:', result);
        
        if (result.data && result.data.length > 0) {
            let html = '<table><thead><tr><th>NIF</th><th>Nombre</th><th>Teléfono</th><th>Banco</th><th>Cuenta</th></tr></thead><tbody>';
            
            result.data.forEach(c => {
                html += `<tr>
                    <td>${c.nif}</td>
                    <td>${c.nombre}</td>
                    <td>${c.telefono}</td>
                    <td>${c.banco}</td>
                    <td>${c.num_cuenta}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            document.getElementById('tablaColaboradores').innerHTML = html;
        } else {
            document.getElementById('tablaColaboradores').innerHTML = 
                '<div class="empty-state">No hay colaboradores registrados</div>';
        }
    } catch (error) {
        console.error('Error al cargar colaboradores:', error);
        document.getElementById('tablaColaboradores').innerHTML = 
            '<div class="empty-state">Error al cargar datos. Verifique la conexión.</div>';
    }
}

// ==================== FUNCIONES PARA PAGOS ====================

async function guardarPago() {
    const data = {
        concepto: document.getElementById('concepto').value.trim(),
        cantidad: document.getElementById('cantidad').value,
        fecha_pago: document.getElementById('fecha_pago').value,
        nif_colaborador: document.getElementById('nif_colaborador_pago').value.trim(),
        codigo_tipo_pago: document.getElementById('codigo_tipo_pago').value.trim()
    };

    // Validación
    if (!data.concepto || !data.cantidad || !data.fecha_pago || !data.nif_colaborador || !data.codigo_tipo_pago) {
        mostrarMensaje('Por favor complete todos los campos', 'error');
        return;
    }

    try {
        console.log('Enviando pago:', data);
        
        const response = await fetch(API_URL + 'pagos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        console.log('Respuesta del servidor:', result);
        
        mostrarMensaje(
            result.message || 'Pago guardado exitosamente', 
            result.success ? 'success' : 'error'
        );
        
        if (result.success) {
            // Limpiar formulario
            document.getElementById('concepto').value = '';
            document.getElementById('cantidad').value = '';
            document.getElementById('fecha_pago').value = '';
            document.getElementById('nif_colaborador_pago').value = '';
            document.getElementById('codigo_tipo_pago').value = '';
            
            // Recargar tabla
            cargarPagos();
        }
    } catch (error) {
        console.error('Error al guardar pago:', error);
        mostrarMensaje('Error de conexión. Verifique que XAMPP esté ejecutándose.', 'error');
    }
}

async function cargarPagos() {
    try {
        console.log('Cargando pagos...');
        
        const response = await fetch(API_URL + 'pagos.php');
        const result = await response.json();
        
        console.log('Pagos recibidos:', result);
        
        if (result.data && result.data.length > 0) {
            let html = '<table><thead><tr><th>No.</th><th>Concepto</th><th>Cantidad</th><th>Fecha</th><th>Colaborador</th><th>Tipo</th></tr></thead><tbody>';
            
            result.data.forEach(p => {
                html += `<tr>
                    <td>${p.num_pago}</td>
                    <td>${p.concepto}</td>
                    <td>$${parseFloat(p.cantidad).toFixed(2)}</td>
                    <td>${p.fecha_pago}</td>
                    <td>${p.nombre_colaborador}</td>
                    <td>${p.tipo_pago_desc}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            document.getElementById('tablaPagos').innerHTML = html;
        } else {
            document.getElementById('tablaPagos').innerHTML = 
                '<div class="empty-state">No hay pagos registrados</div>';
        }
    } catch (error) {
        console.error('Error al cargar pagos:', error);
        document.getElementById('tablaPagos').innerHTML = 
            '<div class="empty-state">Error al cargar datos. Verifique la conexión.</div>';
    }
}

// Verificar que el script se cargó correctamente
console.log('Script cargado correctamente');
console.log('API URL:', API_URL);