<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Académico</title>
    <link rel="stylesheet" href="rcss/style.css">
</head>
<body>

    
    <header class="header">
        <div class="header-content">
            <div class="header-logo">
                <div class="logo-text">
                    <h1>Registro Académico</h1>
                    <span>Sistema de Gestión Estudiantil</span>
                </div>
            </div>
        </div>
    </header>

    
    <main class="main-content">

        
        <div class="toolbar">
            <div class="toolbar-actions">
                
                <div class="dropdown">
                    <button class="btn btn-primary" id="btnAgregar">
                        <span class="btn-icon">＋</span> Agregar <span class="arrow">▾</span>
                    </button>
                    <div class="dropdown-menu" id="dropdownAgregar">
                        <button class="dropdown-item" onclick="abrirModal('alumno')">Alumno</button>
                        <button class="dropdown-item" onclick="abrirModal('seccion')">Sección</button>
                    </div>
                </div>

                <button class="btn btn-secondary" id="btnEditar" onclick="editarSeleccionado()"> Editar </button>
                <button class="btn btn-danger" id="btnEliminar" onclick="eliminarSeleccionado()"> Eliminar </button>
            </div>

            
            <div class="toolbar-filter">
                <label for="selectSeccion">SECCIÓN:</label>
                <select id="selectSeccion" class="select-seccion" onchange="filtrarPorSeccion()">
                    <option value="">-- Todas las secciones --</option>
                    
                </select>
            </div>
        </div>

        
        <div class="table-container">
            <table class="tabla-alumnos" id="tablaAlumnos">
                <thead>
                    <tr>
                        <th class="col-numero">#</th>
                        <th class="col-nie">NIE</th>
                        <th class="col-apellidos">APELLIDOS</th>
                        <th class="col-nombres">NOMBRES</th>
                        <th class="col-sexo">SEXO</th>
                        <th class="col-fecha">FECHA DE NACIMIENTO</th>
                        <th class="col-edad">EDAD</th>
                        <th class="col-direccion">DIRECCIÓN</th>
                        <th class="col-estado">ESTADO</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    
                    <tr class="fila-vacia">
                        <td colspan="9">Cargando datos...</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

    
    <div class="modal-overlay" id="modalAlumno">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalAlumnoTitulo">Agregar Alumno</h2>
                <button class="modal-close" onclick="cerrarModal('modalAlumno')">✕</button>
            </div>
            <div class="modal-body">
                <form id="formAlumno" novalidate>
                    <input type="hidden" id="alumno_id" name="id_alumno">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nie">NIE <span class="req">*</span></label>
                            <input type="text" id="nie" name="nie" placeholder="Ingrese nie" required>
                        </div>

                        <div class="form-group">
                            <label for="sexo">Sexo <span class="req">*</span></label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Seleccionar</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="apellidos">Apellidos <span class="req">*</span></label>
                            <input type="text" id="apellidos" name="apellidos" placeholder="Ingrese apellidos" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="nombres">Nombres <span class="req">*</span></label>
                            <input type="text" id="nombres" name="nombres" placeholder="Ingrese nombres" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento">
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado <span class="req">*</span></label>
                            <select id="estado" name="estado" required>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="direccion">Dirección</label>
                            <textarea id="direccion" name="direccion" placeholder="Dirección del alumno..." rows="2"></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="id_seccion">Sección <span class="req">*</span></label>
                            <select id="id_seccion" name="id_seccion" required>
                                <option value="">-- Seleccionar sección --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="cerrarModal('modalAlumno')">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="modal-overlay" id="modalSeccion">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2>Agregar Sección</h2>
                <button class="modal-close" onclick="cerrarModal('modalSeccion')">✕</button>
            </div>
            <div class="modal-body">
                <form id="formSeccion" novalidate>
                    <div class="form-group">
                        <label for="nombre_seccion">Nombre de la Sección <span class="req">*</span></label>
                        <input type="text" id="nombre_seccion" name="nombre_seccion" placeholder="Ingrese seccion" required>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="cerrarModal('modalSeccion')">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="modal-overlay" id="modalConfirmar">
        <div class="modal modal-sm">
            <div class="modal-header modal-header-danger">
                <h2>Confirmar eliminación</h2>
                <button class="modal-close" onclick="cerrarModal('modalConfirmar')">✕</button>
            </div>
            <div class="modal-body">
                <p class="confirm-msg">¿Estás seguro de que deseas eliminar este alumno? Esta acción no se puede deshacer.</p>
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="cerrarModal('modalConfirmar')">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    
    <div class="toast" id="toast"></div>

    <script src="app.js"></script>
</body>
</html>