// usuario.js
$(document).ready(function() {
    // Verificación de pensión
    $('#form-verificacion').on('submit', function(e) {
        e.preventDefault();
        let cedula = $('#cedula').val();

        $.ajax({
            url: 'controlador/con_verificar_pension.php',
            type: 'POST',
            data: { cedula: cedula },
            success: function(response) {
                $('#resultado').html(response);
                // Agregar event listeners a los botones de detalles
                $('.btn-detalles').on('click', function() {
                    let cedulaDetalles = $(this).data('cedula');
                    cargarDetallesCompletos(cedulaDetalles);
                });
            },
            error: function() {
                $('#resultado').html('<div class="alert alert-danger">Error en la consulta</div>');
            }
        });
    });

    // Función para cargar detalles completos
    function cargarDetallesCompletos(cedula) {
        $.ajax({
            url: 'controlador/con_verificar_pension.php',
            type: 'POST',
            data: { detalles_cedula: cedula },
            success: function(response) {
                $('#detallesContenido').html(response);
                $('#modalDetalles').modal('show');
            },
            error: function() {
                $('#detallesContenido').html('<div class="alert alert-danger">Error al cargar los detalles</div>');
                $('#modalDetalles').modal('show');
            }
        });
    }
});

// Función para limpiar verificación
function limpiarVerificacion() {
    $('#form-verificacion')[0].reset();
    $('#resultado').empty();
}

$(document).ready(function() {
    // Cargar datos cuando se muestra la pestaña de modificación
    $('a[href="#modificacion"]').on('shown.bs.tab', function(e) {
        cargarPensionados();
    });

    // Cargar datos al cambiar entre pestañas
    $('#pensionados-tab').on('shown.bs.tab', function(e) {
        cargarPensionados();
    });

    $('#ciudadanos-tab').on('shown.bs.tab', function(e) {
        cargarCiudadanos();
    });

    $('#tutores-tab').on('shown.bs.tab', function(e) {
        cargarTutores();
    });

    // Formulario Pensionado
    $('#formPensionado').on('submit', function(e) {
        e.preventDefault();
        guardarPensionado();
    });

    // Formulario Ciudadano
    $('#formCiudadano').on('submit', function(e) {
        e.preventDefault();
        guardarCiudadano();
    });

    // Formulario Tutor
    $('#formTutor').on('submit', function(e) {
        e.preventDefault();
        guardarTutor();
    });
});

// Funciones para cargar datos
function cargarPensionados() {
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: { accion: 'listarPensionados' },
        success: function(response) {
            $('#tablaPensionados').html(response);
        }
    });
}

function cargarCiudadanos() {
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: { accion: 'listarCiudadanos' },
        success: function(response) {
            $('#tablaCiudadanos').html(response);
        }
    });
}

function cargarTutores() {
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: { accion: 'listarTutores' },
        success: function(response) {
            $('#tablaTutores').html(response);
        }
    });
}

// Funciones para mostrar modales
function mostrarModalPensionado(id = null) {
    $('#modalPensionado').modal('show');
    $('#formPensionado')[0].reset();
    
    if (id) {
        let partes = id.split('_');
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: {
                accion: 'obtenerPensionado',
                cedula_pensionado: partes[0],
                tipo_pension: partes[1]
            },
            dataType: 'json',
            success: function(data) {
                $('#pensionado_id').val(id);
                $('#nac_pensionado').val(data.nac_pensionado);
                $('#cedula_pensionado').val(data.cedula_pensionado);
                $('#tipo_pension').val(data.tipo_pension);
                $('#nac_cobrador').val(data.nac_cobrador);
                $('#cedula_cobrador').val(data.cedula_cobrador);
            }
        });
    } else {
        $('#pensionado_id').val('');
    }
}

function mostrarModalCiudadano(cedula = null) {
    $('#modalCiudadano').modal('show');
    $('#formCiudadano')[0].reset();
    
    if (cedula) {
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: { accion: 'obtenerCiudadano', cedula: cedula },
            dataType: 'json',
            success: function(data) {
                $('#ciudadano_id').val(data.cedula);
                $('#nacionalidad').val(data.nacionalidad);
                $('#cedula').val(data.cedula);
                $('#primer_nombre').val(data.primer_nombre);
                $('#segundo_nombre').val(data.segundo_nombre);
                $('#primer_apellido').val(data.primer_apellido);
                $('#segundo_apellido').val(data.segundo_apellido);
                $('#estado_civil').val(data.estado_civil);
                $('#fecha_nacimiento').val(data.fecha_nacimiento);
            }
        });
    } else {
        $('#ciudadano_id').val('');
    }
}

function mostrarModalTutor(cedula_nino = null) {
    $('#modalTutor').modal('show');
    $('#formTutor')[0].reset();
    
    if (cedula_nino) {
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: { accion: 'obtenerTutor', cedula_nino: cedula_nino },
            dataType: 'json',
            success: function(data) {
                $('#tutor_id').val(data.cedula_nino);
                $('#nacionalidad_tutor').val(data.nacionalidad_tutor);
                $('#cedula_tutor').val(data.cedula_tutor);
                $('#nacionalidad_nino').val(data.nacionalidad_nino);
                $('#cedula_nino').val(data.cedula_nino);
                $('#parentesco').val(data.parentesco);
                $('#fecha_asignacion').val(data.fecha_asignacion);
            }
        });
    } else {
        $('#tutor_id').val('');
    }
}

// Funciones para guardar datos
function guardarPensionado() {
    let formData = $('#formPensionado').serialize() + '&accion=guardarPensionado';
    
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            if (response === 'success') {
                $('#modalPensionado').modal('hide');
                cargarPensionados();
                alert('Pensionado guardado correctamente');
            } else {
                alert('Error al guardar el pensionado');
            }
        }
    });
}

function guardarCiudadano() {
    let formData = $('#formCiudadano').serialize() + '&accion=guardarCiudadano';
    
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            if (response === 'success') {
                $('#modalCiudadano').modal('hide');
                cargarCiudadanos();
                alert('Ciudadano guardado correctamente');
            } else {
                alert('Error al guardar el ciudadano');
            }
        }
    });
}

function guardarTutor() {
    let formData = $('#formTutor').serialize() + '&accion=guardarTutor';
    
    $.ajax({
        url: 'controlador/con_gestion_pensionados.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            if (response === 'success') {
                $('#modalTutor').modal('hide');
                cargarTutores();
                alert('Tutor guardado correctamente');
            } else {
                alert('Error al guardar el tutor');
            }
        }
    });
}

// Funciones para eliminar datos
function eliminarPensionado(id) {
    if (confirm('¿Está seguro de eliminar este pensionado?')) {
        let partes = id.split('_');
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: {
                accion: 'eliminarPensionado',
                cedula_pensionado: partes[0],
                tipo_pension: partes[1]
            },
            success: function(response) {
                if (response === 'success') {
                    cargarPensionados();
                    alert('Pensionado eliminado correctamente');
                } else {
                    alert('Error al eliminar el pensionado');
                }
            }
        });
    }
}

function eliminarCiudadano(cedula) {
    if (confirm('¿Está seguro de eliminar este ciudadano?')) {
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: { accion: 'eliminarCiudadano', cedula: cedula },
            success: function(response) {
                if (response === 'success') {
                    cargarCiudadanos();
                    alert('Ciudadano eliminado correctamente');
                } else {
                    alert('Error al eliminar el ciudadano');
                }
            }
        });
    }
}

function eliminarTutor(cedula_nino) {
    if (confirm('¿Está seguro de eliminar este tutor?')) {
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: { accion: 'eliminarTutor', cedula_nino: cedula_nino },
            success: function(response) {
                if (response === 'success') {
                    cargarTutores();
                    alert('Tutor eliminado correctamente');
                } else {
                    alert('Error al eliminar el tutor');
                }
            }
        });
    }
}

function bloquearCiudadano(cedula, estado) {
    let accion = estado === '1' ? 'desbloquear' : 'bloquear';
    if (confirm(`¿Está seguro de ${accion} este ciudadano?`)) {
        let nuevoEstado = estado === '1' ? '0' : '1';
        $.ajax({
            url: 'controlador/con_gestion_pensionados.php',
            type: 'POST',
            data: {
                accion: 'bloquearCiudadano',
                cedula: cedula,
                estado: nuevoEstado
            },
            success: function(response) {
                if (response === 'success') {
                    cargarCiudadanos();
                    alert(`Ciudadano ${accion}ado correctamente`);
                } else {
                    alert(`Error al ${accion} el ciudadano`);
                }
            }
        });
    }
}
