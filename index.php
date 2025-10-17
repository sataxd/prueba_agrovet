<?php
include 'config.php';
include 'employees.php';

$database = new Database();
$db = $database->getConnection();
$trabajador = new Employees($db);

$mensaje = "";

// Eliminar trabajador
if(isset($_GET['eliminar'])) {
    $trabajador->id = $_GET['eliminar'];
    if($trabajador->eliminar()) {
        $mensaje = "<div class='alert alert-success'>Trabajador eliminado correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al eliminar trabajador.</div>";
    }
}

if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'actualizado') {
    echo "<div class='alert alert-success'>Trabajador actualizado correctamente.</div>";
}

if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'registrado') {
    echo "<div class='alert alert-success'>Trabajador registrado correctamente.</div>";
}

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
        
        <!-- Lista de Trabajadores -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lista de Trabajadores</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombres</th>
                                <th>Ap. Paterno</th>
                                <th>Ap. Materno</th>
                                <th>Nro. Documento</th>
                                <th>Sexo</th>
                                <th>Fecha Nac.</th>
                                <th>Dirección</th>
                                <th>Ubigeo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            $stmt = $trabajador->leer();
                           
                            if($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                   
                                    extract($row);
                                    echo "<tr>";
                                    echo "<td>{$id}</td>";
                                    echo "<td>{$fullname}</td>";
                                    echo "<td>{$paternal_surname}</td>";
                                    echo "<td>{$maternal_surname}</td>";
                                    echo "<td>{$type_document}: {$number_document}</td>";
                                    echo "<td>" . ($gender == 'Masculino' ? 'Masculino' : 'Femenino') . "</td>";
                                    echo "<td>" . date('d/m/Y', strtotime($date_birth)) . "</td>";
                                    echo "<td>{$address_home}</td>";
                                    echo "<td>{$department} - {$province} - {$district}</td>";
                                    echo "<td class='table-actions'>";
                                    echo "<a href='insertEmployee.php?accion=editar&id={$id}' class='btn btn-sm btn-warning'>Editar</a> ";
                                    echo "<a href='index.php?eliminar={$id}' class='btn btn-sm btn-danger' onclick='return confirm(\"¿Está seguro de eliminar este trabajador?\")'>Eliminar</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No hay trabajadores registrados</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <a href="insertEmployee.php" class="btn btn-success">Agregar personal</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>