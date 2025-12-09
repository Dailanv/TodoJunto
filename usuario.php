<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'usuario') {
    header('Location: vis_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="usuario.css">
</head>
<body>
    <!-- Header -->
    <div class="header-container">
        <div class="header-content">
            <div class="logo-section">
                <img src="../complementos/img/logo-ivss.png" alt="Logo" class="logo">
                <span class="app-name">IVSS</span>
            </div>
            <div class="user-section">
                <span class="welcome-text">Bienvenido Usuario: <?php echo $_SESSION['usuario']['nombre']; ?></span>
                <a href="../controlador/con_logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#verificacion" data-bs-toggle="tab">
                                <i class="fas fa-search"></i> Verificación de Cédula
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#modificacion" data-bs-toggle="tab">
                                <i class="fas fa-users"></i> Modificación de Datos
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="tab-content">
                    <!-- Pestaña de Verificación -->
                    <div class="tab-pane fade show active" id="verificacion" role="tabpanel">
                        <div class="container mt-5">
                            <!-- Formulario de verificación -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5>Verificación de Pensión de Sobreviviente</h5>
                                </div>
                                <div class="card-body">
                                    <form id="form-verificacion">
                                        <div class="mb-3">
                                            <label for="cedula" class="form-label">Cédula:</label>
                                            <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ingrese la cédula" required>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Buscar Información
                                            </button>
                                            <button type="button" class="btn btn-secondary" onclick="limpiarVerificacion()">
                                                <i class="fas fa-broom"></i> Limpiar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Resultados -->
                            <div id="resultado" class="mt-4"></div>

                            <!-- Modal para detalles completos -->
                            <div class="modal fade" id="modalDetalles" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detalles Completos</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" id="detallesContenido">
                                            <!-- Contenido cargado por AJAX -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Modificación de Datos -->
                    <div class="tab-pane fade" id="modificacion" role="tabpanel">
                        <div class="container mt-4">
                            <ul class="nav nav-tabs" id="modificacionTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pensionados-tab" data-bs-toggle="tab" data-bs-target="#pensionados" type="button" role="tab">
                                        Pensionados
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="ciudadanos-tab" data-bs-toggle="tab" data-bs-target="#ciudadanos" type="button" role="tab">
                                        Ciudadanos
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tutores-tab" data-bs-toggle="tab" data-bs-target="#tutores" type="button" role="tab">
                                        Tutores
                                    </button>
                                </li>
                            </ul>
                            
                            <div class="tab-content p-3 border border-top-0 rounded-bottom">
                                <!-- Tabla de Pensionados -->
                                <div class="tab-pane fade show active" id="pensionados" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4>Gestión de Pensionados</h4>
                                        <button type="button" class="btn btn-primary" onclick="mostrarModalPensionado()">
                                            <i class="fas fa-plus"></i> Nuevo Pensionado
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Nacionalidad Pensionado</th>
                                                    <th>Cédula Pensionado</th>
                                                    <th>Tipo Pensión</th>
                                                    <th>Nacionalidad Cobrador</th>
                                                    <th>Cédula Cobrador</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tablaPensionados">
                                                <!-- Los datos se cargarán aquí -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tabla de Ciudadanos -->
                                <div class="tab-pane fade" id="ciudadanos" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4>Gestión de Ciudadanos</h4>
                                        <button type="button" class="btn btn-primary" onclick="mostrarModalCiudadano()">
                                            <i class="fas fa-plus"></i> Nuevo Ciudadano
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Nacionalidad</th>
                                                    <th>Cédula</th>
                                                    <th>Nombre Completo</th>
                                                    <th>Estado Civil</th>
                                                    <th>Fecha Nacimiento</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tablaCiudadanos">
                                                <!-- Los datos se cargarán aquí -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tabla de Tutores -->
                                <div class="tab-pane fade" id="tutores" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4>Gestión de Tutores</h4>
                                        <button type="button" class="btn btn-primary" onclick="mostrarModalTutor()">
                                            <i class="fas fa-plus"></i> Nuevo Tutor
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Nacionalidad Tutor</th>
                                                    <th>Cédula Tutor</th>
                                                    <th>Nombre Tutor</th>
                                                    <th>Nacionalidad Niño</th>
                                                    <th>Cédula Niño</th>
                                                    <th>Nombre Niño</th>
                                                    <th>Parentesco</th>
                                                    <th>Fecha Asignación</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tablaTutores">
                                                <!-- Los datos se cargarán aquí -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal para Pensionados -->
    <div class="modal fade" id="modalPensionado" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Gestión de Pensionado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formPensionado">
                    <div class="modal-body">
                        <input type="hidden" id="pensionado_id" name="pensionado_id">
                        <div class="mb-3">
                            <label for="nac_pensionado" class="form-label">Nacionalidad Pensionado</label>
                            <select class="form-select" id="nac_pensionado" name="nac_pensionado" required>
                                <option value="V">V</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cedula_pensionado" class="form-label">Cédula Pensionado</label>
                            <input type="text" class="form-control" id="cedula_pensionado" name="cedula_pensionado" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipo_pension" class="form-label">Tipo de Pensión</label>
                            <select class="form-select" id="tipo_pension" name="tipo_pension" required>
                                <option value="Jubilación">Jubilación</option>
                                <option value="Sobreviviente">Sobreviviente</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nac_cobrador" class="form-label">Nacionalidad Cobrador</label>
                            <select class="form-select" id="nac_cobrador" name="nac_cobrador" required>
                                <option value="V">V</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cedula_cobrador" class="form-label">Cédula Cobrador</label>
                            <input type="text" class="form-control" id="cedula_cobrador" name="cedula_cobrador" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Ciudadanos -->
    <div class="modal fade" id="modalCiudadano" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Gestión de Ciudadano</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formCiudadano">
                    <div class="modal-body">
                        <input type="hidden" id="ciudadano_id" name="ciudadano_id">
                        <div class="mb-3">
                            <label for="nacionalidad" class="form-label">Nacionalidad</label>
                            <select class="form-select" id="nacionalidad" name="nacionalidad" required>
                                <option value="V">V</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" required>
                        </div>
                        <div class="mb-3">
                            <label for="primer_nombre" class="form-label">Primer Nombre</label>
                            <input type="text" class="form-control" id="primer_nombre" name="primer_nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="segundo_nombre" class="form-label">Segundo Nombre</label>
                            <input type="text" class="form-control" id="segundo_nombre" name="segundo_nombre">
                        </div>
                        <div class="mb-3">
                            <label for="primer_apellido" class="form-label">Primer Apellido</label>
                            <input type="text" class="form-control" id="primer_apellido" name="primer_apellido" required>
                        </div>
                        <div class="mb-3">
                            <label for="segundo_apellido" class="form-label">Segundo Apellido</label>
                            <input type="text" class="form-control" id="segundo_apellido" name="segundo_apellido">
                        </div>
                        <div class="mb-3">
                            <label for="estado_civil" class="form-label">Estado Civil</label>
                            <select class="form-select" id="estado_civil" name="estado_civil" required>
                                <option value="Soltero">Soltero</option>
                                <option value="Casado">Casado</option>
                                <option value="Divorciado">Divorciado</option>
                                <option value="Viudo">Viudo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Tutores -->
    <div class="modal fade" id="modalTutor" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Gestión de Tutor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTutor">
                    <div class="modal-body">
                        <input type="hidden" id="tutor_id" name="tutor_id">
                        <div class="mb-3">
                            <label for="nacionalidad_tutor" class="form-label">Nacionalidad Tutor</label>
                            <select class="form-select" id="nacionalidad_tutor" name="nacionalidad_tutor" required>
                                <option value="V">V</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cedula_tutor" class="form-label">Cédula Tutor</label>
                            <input type="text" class="form-control" id="cedula_tutor" name="cedula_tutor" required>
                        </div>
                        <div class="mb-3">
                            <label for="nacionalidad_nino" class="form-label">Nacionalidad Niño</label>
                            <select class="form-select" id="nacionalidad_nino" name="nacionalidad_nino" required>
                                <option value="V">V</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cedula_nino" class="form-label">Cédula Niño</label>
                            <input type="text" class="form-control" id="cedula_nino" name="cedula_nino" required>
                        </div>
                        <div class="mb-3">
                            <label for="parentesco" class="form-label">Parentesco</label>
                            <input type="text" class="form-control" id="parentesco" name="parentesco" required>
                        </div>
                        <div class="mb-3">
                            <label for="fecha_asignacion" class="form-label">Fecha de Asignación</label>
                            <input type="date" class="form-control" id="fecha_asignacion" name="fecha_asignacion" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="usuario.js"></script>
</body>
</html>
