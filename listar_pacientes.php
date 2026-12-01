<?php
include("seguridad.php");
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

// Si hay búsqueda
$busqueda = "";
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $busqueda = $conn->real_escape_string($_GET['q']);
    $result = $conn->query("SELECT * FROM pacientes 
                            WHERE nombre LIKE '%$busqueda%' 
                            ORDER BY nombre ASC");
} else {
    $result = $conn->query("SELECT * FROM pacientes ORDER BY nombre ASC");
}

function calcularEdad($fecha_nacimiento) {
    if (empty($fecha_nacimiento)) return "Sin registro";

    $fechaNac = new DateTime($fecha_nacimiento);
    $hoy = new DateTime();

    $diff = $hoy->diff($fechaNac);

    if ($diff->y > 0) {
        $edad = $diff->y . " año" . ($diff->y > 1 ? "s" : "");
        if ($diff->m > 0) $edad .= " " . $diff->m . " mes" . ($diff->m > 1 ? "es" : "");
        return ucfirst($edad);
    } elseif ($diff->m > 0) {
        return ucfirst($diff->m . " mes" . ($diff->m > 1 ? "es" : ""));
    } else {
        return ucfirst($diff->d . " día" . ($diff->d > 1 ? "s" : ""));
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expedientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Expedientes</h2>

        <form method="get" class="d-flex" style="max-width:400px;">
            <input type="text" name="q" class="form-control me-2" 
                   placeholder="Buscar" value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>Nombre</th>
            <th>Edad Actual</th>
            <th>Papá</th>
            <th>Mamá</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= calcularEdad($row['fecha_nacimiento']) ?></td>
                <td><?= htmlspecialchars($row['papa']) ?></td>
                <td><?= htmlspecialchars($row['mama']) ?></td>
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td>
                    <a href="ver_paciente.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                    <?php if ($_SESSION['rol'] != 'recepcion'): ?>
                        <a href="editar_paciente.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['rol'] == 'admin'): ?>
                        <a href="eliminar_paciente.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No se encontraron pacientes</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
