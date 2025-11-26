<?php
// Frontend básico para gestión de usuarios

// Configuración de la API
$apiBaseUrl = 'http://api:8080/api/usuarios';

// Función para hacer requests HTTP
function httpRequest($url, $method = 'GET', $data = null) {
    $options = [
        'http' => [
            'header' => "Content-Type: application/json\r\n",
            'method' => $method,
            'ignore_errors' => true
        ]
    ];
    
    if ($data !== null) {
        $options['http']['content'] = json_encode($data);
    }
    
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    return $result ? json_decode($result, true) : null;
}

// ✨ Función para calcular edad
function calcularEdad($fechaNacimiento) {
    $hoy = new DateTime();
    $nacimiento = new DateTime($fechaNacimiento);
    $edad = $hoy->diff($nacimiento);
    return $edad->y;
}

// Obtener acción
$action = $_GET['action'] ?? 'list';

// Manejar formularios POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'apellido' => $_POST['apellido'] ?? '',
        'fechaNacimiento' => $_POST['fechaNacimiento'] ?? ''
    ];
    
    if ($action === 'create') {
        httpRequest($apiBaseUrl, 'POST', $data);
        header('Location: ?action=list&success=Usuario creado correctamente');
        exit;
    } elseif ($action === 'edit' && isset($_POST['id'])) {
        httpRequest($apiBaseUrl . '/' . $_POST['id'], 'PUT', $data);
        header('Location: ?action=list&success=Usuario actualizado correctamente');
        exit;
    }
}

// Manejar DELETE
if ($action === 'delete' && isset($_GET['id'])) {
    httpRequest($apiBaseUrl . '/' . $_GET['id'], 'DELETE');
    header('Location: ?action=list&success=Usuario eliminado correctamente');
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="?action=list">
                <i class="fas fa-users"></i> Gestión de Usuarios
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
            <!-- Lista de usuarios -->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-0"><i class="fas fa-users"></i> Lista de Usuarios</h4>
                        </div>
                        <div class="col-auto">
                            <a href="?action=create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nuevo Usuario
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php 
                    $usuarios = httpRequest($apiBaseUrl);
                    if ($usuarios): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Edad</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($usuario['id']) ?></td>
                                            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                                            <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($usuario['fechaNacimiento'])) ?></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?= calcularEdad($usuario['fechaNacimiento']) ?> años
                                                </span>
                                            </td>
                                            <td>
                                                <a href="?action=view&id=<?= $usuario['id'] ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?action=edit&id=<?= $usuario['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?action=delete&id=<?= $usuario['id'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('¿Eliminar usuario?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay usuarios registrados</h5>
                            <a href="?action=create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Agregar Usuario
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif ($action === 'create' || $action === 'edit'): ?>
            <!-- Formulario crear/editar -->
            <?php 
            $usuario = null;
            if ($action === 'edit' && isset($_GET['id'])) {
                $usuario = httpRequest($apiBaseUrl . '/' . $_GET['id']);
            }
            ?>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-user-<?= $action === 'create' ? 'plus' : 'edit' ?>"></i>
                        <?= $action === 'create' ? 'Crear' : 'Editar' ?> Usuario
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="?action=<?= $action ?>">
                        <?php if ($usuario): ?>
                            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['apellido'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fechaNacimiento" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['fechaNacimiento'] ?? '') ?>">
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?action=list" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>

        <?php elseif ($action === 'view' && isset($_GET['id'])): ?>
            <!-- Ver usuario -->
            <?php $usuario = httpRequest($apiBaseUrl . '/' . $_GET['id']); ?>
            <?php if ($usuario): ?>
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-user"></i> Detalles del Usuario</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>ID:</strong> <?= htmlspecialchars($usuario['id']) ?></p>
                                <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></p>
                                <p><strong>Apellido:</strong> <?= htmlspecialchars($usuario['apellido']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Fecha de Nacimiento:</strong> 
                                   <?= date('d/m/Y', strtotime($usuario['fechaNacimiento'])) ?>
                                </p>
                                <p><strong>Edad:</strong> 
                                   <?= calcularEdad($usuario['fechaNacimiento']) ?> años
                                </p>
                            </div>
                                   <?= date('Y') - date('Y', strtotime($usuario['fechaNacimiento'])) ?> años
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?action=list" class="btn btn-secondary">Volver</a>
                            <a href="?action=edit&id=<?= $usuario['id'] ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>