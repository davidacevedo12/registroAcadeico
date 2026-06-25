let alumnoSeleccionadoId = null;


document.addEventListener('DOMContentLoaded', () => {
    cargarSecciones();
    cargarAlumnos();
    iniciarEventos();
});


function iniciarEventos() {

    
    const btnAgregar = document.getElementById('btnAgregar');
    const dropdown   = document.getElementById('dropdownAgregar');

    btnAgregar.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('activo');
    });

    
    document.addEventListener('click', () => {
        dropdown.classList.remove('activo');
    });

    
    document.getElementById('formAlumno').addEventListener('submit', (e) => {
        e.preventDefault();
        guardarAlumno();
    });

    
    document.getElementById('formSeccion').addEventListener('submit', (e) => {
        e.preventDefault();
        guardarSeccion();
    });
}


function cargarSecciones() {
    fetch('carga_datos.php?accion=obtener_secciones')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const selectToolbar = document.getElementById('selectSeccion');
                const selectModal   = document.getElementById('id_seccion');

                
                selectToolbar.innerHTML = '<option value="">-- Todas las secciones --</option>';
                selectModal.innerHTML   = '<option value="">-- Seleccionar sección --</option>';

                data.secciones.forEach(sec => {
                    const opcion1 = new Option(sec.nombre_seccion, sec.idseccion);
                    const opcion2 = new Option(sec.nombre_seccion, sec.idseccion);
                    selectToolbar.appendChild(opcion1);
                    selectModal.appendChild(opcion2);
                });
            }
        })
        .catch(err => console.error('Error cargando secciones:', err));
}


function cargarAlumnos(id_seccion = '') {
    const tbody = document.getElementById('cuerpoTabla');
    tbody.innerHTML = '<tr class="fila-vacia"><td colspan="9">Cargando datos...</td></tr>';
    alumnoSeleccionadoId = null;

    let url = 'carga_datos.php?accion=obtener_alumnos';
    if (id_seccion) url += '&id_seccion=' + id_seccion;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            tbody.innerHTML = '';

            if (!data.success || data.alumnos.length === 0) {
                tbody.innerHTML = '<tr class="fila-vacia"><td colspan="9">No hay alumnos registrados.</td></tr>';
                return;
            }

            data.alumnos.forEach((alumno, index) => {
                const fila = document.createElement('tr');
                fila.dataset.id = alumno.idalumnos;

                
                let fecha = '—';
                if (alumno.fecha_nacimiento) {
                    const partes = alumno.fecha_nacimiento.split('-');
                    fecha = `${partes[2]}/${partes[1]}/${partes[0]}`;
                }

                const edad      = alumno.edad ?? '—';
                const direccion = alumno.direccion || '—';

                fila.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${alumno.nie}</td>
                    <td>${alumno.apellidos}</td>
                    <td>${alumno.nombres}</td>
                    <td><span class="badge-sexo ${alumno.sexo}">${alumno.sexo}</span></td>
                    <td>${fecha}</td>
                    <td>${edad}</td>
                    <td>${direccion}</td>
                    <td><span class="badge-estado ${alumno.estado.toLowerCase()}">${alumno.estado}</span></td>
                `;

                
                fila.addEventListener('click', () => seleccionarFila(fila, alumno.idalumnos));

                tbody.appendChild(fila);
            });
        })
        .catch(err => {
            tbody.innerHTML = '<tr class="fila-vacia"><td colspan="9">Error al cargar los datos.</td></tr>';
            console.error('Error:', err);
        });
}


function seleccionarFila(fila, id) {
   
    if (alumnoSeleccionadoId === id) {
        fila.classList.remove('seleccionada');
        alumnoSeleccionadoId = null;
        return;
    }

    
    document.querySelectorAll('#cuerpoTabla tr').forEach(f => f.classList.remove('seleccionada'));

    fila.classList.add('seleccionada');
    alumnoSeleccionadoId = id;
}


function filtrarPorSeccion() {
    const id_seccion = document.getElementById('selectSeccion').value;
    cargarAlumnos(id_seccion);
}


function abrirModal(tipo) {
    if (tipo === 'alumno') {
        document.getElementById('modalAlumnoTitulo').textContent = 'Agregar Alumno';
        document.getElementById('formAlumno').reset();
        document.getElementById('alumno_id').value = '';
        document.getElementById('modalAlumno').classList.add('activo');

    } else if (tipo === 'seccion') {
        document.getElementById('formSeccion').reset();
        document.getElementById('modalSeccion').classList.add('activo');
    }
}


function cerrarModal(idModal) {
    document.getElementById(idModal).classList.remove('activo');
}


document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.classList.remove('activo');
        }
    });
});


function guardarAlumno() {
    const form     = document.getElementById('formAlumno');
    const formData = new FormData(form);
    formData.append('accion', 'guardar_alumno');

    fetch('guardar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            cerrarModal('modalAlumno');
            mostrarToast(data.mensaje, 'exito');
            cargarAlumnos(document.getElementById('selectSeccion').value);
        } else {
            mostrarToast(data.mensaje, 'error');
        }
    })
    .catch(err => {
        mostrarToast('Error de conexión.', 'error');
        console.error('Error:', err);
    });
}


function guardarSeccion() {
    const form     = document.getElementById('formSeccion');
    const formData = new FormData(form);
    formData.append('accion', 'guardar_seccion');

    fetch('guardar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            cerrarModal('modalSeccion');
            mostrarToast(data.mensaje, 'exito');
            cargarSecciones();
        } else {
            mostrarToast(data.mensaje, 'error');
        }
    })
    .catch(err => {
        mostrarToast('Error de conexión.', 'error');
        console.error('Error:', err);
    });
}


function editarSeleccionado() {
    if (!alumnoSeleccionadoId) {
        mostrarToast('Selecciona un alumno de la tabla primero.', 'info');
        return;
    }

    fetch(`carga_datos.php?accion=obtener_alumno&id_alumno=${alumnoSeleccionadoId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const a = data.alumno;

                
                document.getElementById('alumno_id').value        = a.idalumnos;
                document.getElementById('nie').value              = a.nie;
                document.getElementById('apellidos').value        = a.apellidos;
                document.getElementById('nombres').value          = a.nombres;
                document.getElementById('sexo').value             = a.sexo;
                document.getElementById('fecha_nacimiento').value = a.fecha_nacimiento ?? '';
                document.getElementById('direccion').value        = a.direccion ?? '';
                document.getElementById('estado').value           = a.estado;
                document.getElementById('id_seccion').value       = a.id_seccion;

                document.getElementById('modalAlumnoTitulo').textContent = 'Editar Alumno';
                document.getElementById('modalAlumno').classList.add('activo');
            } else {
                mostrarToast(data.mensaje, 'error');
            }
        })
        .catch(err => {
            mostrarToast('Error al cargar los datos del alumno.', 'error');
            console.error('Error:', err);
        });
}


function eliminarSeleccionado() {
    if (!alumnoSeleccionadoId) {
        mostrarToast('Selecciona un alumno de la tabla primero.', 'info');
        return;
    }

    
    document.getElementById('modalConfirmar').classList.add('activo');

    
    const btnConfirmar = document.getElementById('btnConfirmarEliminar');

    
    const btnNuevo = btnConfirmar.cloneNode(true);
    btnConfirmar.parentNode.replaceChild(btnNuevo, btnConfirmar);

    btnNuevo.addEventListener('click', () => {
        const formData = new FormData();
        formData.append('accion', 'eliminar_alumno');
        formData.append('id_alumno', alumnoSeleccionadoId);

        fetch('guardar.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            cerrarModal('modalConfirmar');
            if (data.success) {
                mostrarToast(data.mensaje, 'exito');
                cargarAlumnos(document.getElementById('selectSeccion').value);
            } else {
                mostrarToast(data.mensaje, 'error');
            }
        })
        .catch(err => {
            mostrarToast('Error de conexión.', 'error');
            console.error('Error:', err);
        });
    });
}


function mostrarToast(mensaje, tipo = 'info') {
    const toast = document.getElementById('toast');
    toast.textContent = mensaje;
    toast.className   = `toast ${tipo} visible`;

    setTimeout(() => {
        toast.classList.remove('visible');
    }, 3000);
}