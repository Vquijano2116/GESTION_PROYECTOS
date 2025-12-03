<?php
// colaboradores.php - API para gestión de colaboradores
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        obtenerColaboradores($conn);
        break;
    case 'POST':
        crearColaborador($conn);
        break;
    case 'PUT':
        actualizarColaborador($conn);
        break;
    case 'DELETE':
        eliminarColaborador($conn);
        break;
    default:
        echo json_encode(['error' => 'Método no permitido']);
        break;
}

closeConnection($conn);

// Obtener colaboradores
function obtenerColaboradores($conn) {
    if (isset($_GET['nif'])) {
        $nif = sanitize($_GET['nif']);
        $sql = "SELECT * FROM COLABORADOR WHERE nif = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nif);
    } else {
        $sql = "SELECT * FROM COLABORADOR ORDER BY nombre";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $colaboradores = [];
    
    while ($row = $result->fetch_assoc()) {
        $colaboradores[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $colaboradores
    ]);
}

// Crear colaborador
function crearColaborador($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $nif = sanitize($data['nif']);
    $nombre = sanitize($data['nombre']);
    $domicilio = sanitize($data['domicilio']);
    $telefono = sanitize($data['telefono']);
    $banco = sanitize($data['banco']);
    $num_cuenta = sanitize($data['num_cuenta']);
    
    $sql = "INSERT INTO COLABORADOR (nif, nombre, domicilio, telefono, banco, num_cuenta) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nif, $nombre, $domicilio, $telefono, $banco, $num_cuenta);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Colaborador creado exitosamente',
            'id' => $nif
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al crear colaborador: ' . $stmt->error
        ]);
    }
}

// Actualizar colaborador
function actualizarColaborador($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $nif = sanitize($data['nif']);
    $nombre = sanitize($data['nombre']);
    $domicilio = sanitize($data['domicilio']);
    $telefono = sanitize($data['telefono']);
    $banco = sanitize($data['banco']);
    $num_cuenta = sanitize($data['num_cuenta']);
    
    $sql = "UPDATE COLABORADOR SET nombre=?, domicilio=?, telefono=?, 
            banco=?, num_cuenta=? WHERE nif=?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nombre, $domicilio, $telefono, $banco, $num_cuenta, $nif);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Colaborador actualizado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al actualizar colaborador: ' . $stmt->error
        ]);
    }
}

// Eliminar colaborador
function eliminarColaborador($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $nif = sanitize($data['nif']);
    
    $sql = "DELETE FROM COLABORADOR WHERE nif=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nif);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Colaborador eliminado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al eliminar colaborador: ' . $stmt->error
        ]);
    }
}
?>