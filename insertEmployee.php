<?php
include 'config.php';
include 'employees.php';

$database = new Database();
$db = $database->getConnection();
$trabajador = new Employees($db);

$mensaje = "";
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Procesar formularios
if($_POST) {
    try {
        if(isset($_POST['crear']) || isset($_POST['actualizar'])) {
            $trabajador->fullname = $_POST['fullname'];
            $trabajador->paternal_surname = $_POST['paternal_surname'];
            $trabajador->maternal_surname = $_POST['maternal_surname'];
            $trabajador->type_document = $_POST['type_document'];
            $trabajador->number_document = $_POST['number_document'];
            $trabajador->gender = $_POST['gender'];
            $trabajador->date_birth = $_POST['date_birth'];
            $trabajador->id_department = $_POST['id_department'];
            $trabajador->id_province = $_POST['id_province'];
            $trabajador->id_district = $_POST['id_district'];
            $trabajador->address_home = $_POST['address_home'];

            if(isset($_POST['crear'])) {
                if($trabajador->crear()) {
                    $mensaje = "<div class='alert alert-success'>Trabajador registrado correctamente.</div>";
                    header("Location: index.php?mensaje=registrado");
                    exit;
                } else {
                    $mensaje = "<div class='alert alert-danger'>Error al registrar trabajador.</div>";
                }
            } else if(isset($_POST['actualizar'])) {
                $trabajador->id = $_POST['id'];
                if($trabajador->actualizar()) {
                    $mensaje = "<div class='alert alert-success'>Trabajador actualizado correctamente.</div>";
                    header("Location: index.php?mensaje=actualizado");
                    exit;
                } else {
                    $mensaje = "<div class='alert alert-danger'>Error al actualizar trabajador.</div>";
                }
            }
        }
    } catch (Exception $e) {
        $mensaje = "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
    }
}



// Cargar datos para edición
if($accion == 'editar' && $id > 0) {
    $trabajador->id = $id;
    $trabajador->leerUno();
}


if (isset($_GET['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_GET['action'] === 'provincias' && isset($_GET['id_department'])) {
        $stmt = $trabajador->obtenerProvincias($_GET['id_department']);
        $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($provincias);
        exit; // ⚠️ importante: detener ejecución antes del HTML
    }

    if ($_GET['action'] === 'distritos' && isset($_GET['id_province'])) {
        $stmt = $trabajador->obtenerDistritos($_GET['id_province']);
        $distritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($distritos);
        exit; // ⚠️ importante
    }
}

// Obtener departamentos
$departamentos = $trabajador->obtenerDepartamentos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Planilla de Trabajadores - Perú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 1400px; }
        .table-actions { white-space: nowrap; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Sistema de Planilla de Trabajadores - Perú</h1>
        
        <?php echo $mensaje; ?>
        
        <!-- Formulario de Registro/Edición -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <?php echo ($accion == 'editar') ? 'Editar Trabajador' : 'Registrar Nuevo Trabajador'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="formTrabajador">
                    <?php if($accion == 'editar'): ?>
                        <input type="hidden" name="id" value="<?php echo $trabajador->id; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nombres <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="fullname" 
                                   value="<?php echo isset($trabajador->fullname) ? $trabajador->fullname : ''; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" name="paternal_surname" 
                                   value="<?php echo isset($trabajador->paternal_surname) ? $trabajador->paternal_surname : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" name="maternal_surname" 
                                   value="<?php echo isset($trabajador->maternal_surname) ? $trabajador->maternal_surname : ''; ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tipo de Documento <span class="text-danger">*</span></label>
                            <select class="form-control" name="type_document" id="type_document" required>
                                <option value="">Seleccionar</option>
                                <option value="DNI" <?php echo (isset($trabajador->type_document) && $trabajador->type_document == 'DNI') ? 'selected' : ''; ?>>DNI</option>
                                <option value="RUC" <?php echo (isset($trabajador->type_document) && $trabajador->type_document == 'RUC') ? 'selected' : ''; ?>>RUC</option>
                                <option value="Pasaporte" <?php echo (isset($trabajador->type_document) && $trabajador->type_document == 'Pasaporte') ? 'selected' : ''; ?>>Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Número de Documento <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="number_document" id="number_document"
                                   value="<?php echo isset($trabajador->number_document) ? $trabajador->number_document : ''; ?>" 
                                   pattern="\d*" maxlength="12" required>
                            <small class="form-text text-muted" id="documento_help"></small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Género <span class="text-danger">*</span></label>
                            <select class="form-control" name="gender" required>
                                <option value="">Seleccionar</option>
                                <option value="Masculino" <?php echo (isset($trabajador->gender) && $trabajador->gender == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo (isset($trabajador->gender) && $trabajador->gender == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date_birth" id="date_birth"
                                   value="<?php echo isset($trabajador->date_birth) ? $trabajador->date_birth : ''; ?>" 
                                   max="2007-12-31" required>
                            <small class="form-text text-muted">Debe ser mayor de edad (nacido antes del 2008)</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Departamento <span class="text-danger">*</span></label>
                            <select class="form-control" name="id_department" id="id_department" required>
                                <option value="">Seleccionar departamento</option>
                                <?php
                                while ($depto = $departamentos->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = (isset($trabajador->id_department) && $trabajador->id_department == $depto['id']) ? 'selected' : '';
                                    echo "<option value='{$depto['id']}' {$selected}>{$depto['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Provincia <span class="text-danger">*</span></label>
                            <select class="form-control" name="id_province" id="id_province" required>
                                <option value="">Primero seleccione departamento</option>
                                <?php
                                if(isset($trabajador->id_department)) {
                                    $provincias = $trabajador->obtenerProvincias($trabajador->id_department);
                                    while ($prov = $provincias->fetch(PDO::FETCH_ASSOC)) {
                                        $selected = ($trabajador->id_province == $prov['id']) ? 'selected' : '';
                                        echo "<option value='{$prov['id']}' {$selected}>{$prov['name']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Distrito <span class="text-danger">*</span></label>
                            <select class="form-control" name="id_district" id="id_district" required>
                                <option value="">Primero seleccione provincia</option>
                                <?php
                                if(isset($trabajador->id_province)) {
                                    $distritos = $trabajador->obtenerDistritos($trabajador->id_province);
                                    while ($dist = $distritos->fetch(PDO::FETCH_ASSOC)) {
                                        $selected = ($trabajador->id_district == $dist['id']) ? 'selected' : '';
                                        echo "<option value='{$dist['id']}' {$selected}>{$dist['name']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea class="form-control" name="address_home" rows="3" required><?php echo isset($trabajador->address_home) ? $trabajador->address_home : ''; ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <?php if($accion == 'editar'): ?>
                            <button type="submit" name="actualizar" class="btn btn-primary">Actualizar</button>
                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <?php else: ?>
                            <button type="submit" name="crear" class="btn btn-success">Registrar</button>
                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
                            
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            // Validación de tipo de documento

            $('#type_document').on('change', function() {
                const tipoDoc = $(this).val();
                const numeroDoc = $('#number_document');
                const ayudaDoc = $('#documento_help');

                switch (tipoDoc) {
                    case 'DNI':
                        numeroDoc.attr({ maxlength: 8, pattern: '\\d{8}' });
                        ayudaDoc.text('Ingrese 8 dígitos numéricos');
                        break;
                    case 'RUC':
                        numeroDoc.attr({ maxlength: 11, pattern: '\\d{11}' });
                        ayudaDoc.text('Ingrese 11 dígitos numéricos');
                        break;
                    case 'Pasaporte':
                        numeroDoc.attr({ maxlength: 12, pattern: '\\d{12}' });
                        ayudaDoc.text('Ingrese 12 dígitos numéricos');
                        break;
                    default:
                        numeroDoc.attr({ maxlength: 12, pattern: '\\d*' });
                        ayudaDoc.text('');
                }
            });

           
            // Validar solo números en el documento
        
            $('#number_document').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            
            // Cargar provincias al cambiar el departamento
        
            $('#id_department').on('change', function() {
                const id_department = $(this).val();
                const $provincia = $('#id_province');
                const $distrito = $('#id_district');

                if (id_department) {
                    $.ajax({
                        url: 'insertEmployee.php',
                        method: 'GET',
                        data: { action: 'provincias', id_department },
                        dataType: 'json',
                        success: function(data) {
                            $provincia.html('<option value="">Seleccionar provincia</option>');
                            $distrito.html('<option value="">Primero seleccione provincia</option>');
                            $.each(data, function(index, provincia) {
                                $provincia.append(`<option value="${provincia.id}">${provincia.name}</option>`);
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('Error al cargar provincias:', error);
                            alert('Ocurrió un error al cargar las provincias. Intenta nuevamente.');
                        }
                    });
                } else {
                    $provincia.html('<option value="">Primero seleccione departamento</option>');
                    $distrito.html('<option value="">Primero seleccione provincia</option>');
                }
            });

            
            // Cargar distritos al cambiar la provincia
            
            $('#id_province').on('change', function() {
                const id_province = $(this).val();
                const $distrito = $('#id_district');

                if (id_province) {
                    $.ajax({
                        url: 'insertEmployee.php',
                        method: 'GET',
                        data: { action: 'distritos', id_province },
                        dataType: 'json',
                        success: function(data) {
                            $distrito.html('<option value="">Seleccionar distrito</option>');
                            $.each(data, function(index, distrito) {
                                $distrito.append(`<option value="${distrito.id}">${distrito.name}</option>`);
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('Error al cargar distritos:', error);
                            alert('Ocurrió un error al cargar los distritos. Intenta nuevamente.');
                        }
                    });
                } else {
                    $distrito.html('<option value="">Primero seleccione provincia</option>');
                }
            });

        });
</script>

</body>
</html>