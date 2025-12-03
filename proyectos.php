<?php
// proyectos.php - API para gestión de proyectos
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        obtenerProyectos($conn);
        break;
    case 'POST':
        crearProyecto($conn);
        break;
    case 'PUT':
        actualizarProyecto($conn);
        break;
    case 'DELETE':
        eliminarProyecto($conn);
        break;
    default:
        echo json_encode(['error' => 'Método no permitido']);
        break;
}

closeConnection($conn);

// Obtener proyectos con información del cliente
function obtenerProyectos($conn) {
    if (isset($_GET['codigo'])) {
        $codigo = sanitize($_GET['codigo']);
        $sql = "SELECT p.*, c.razon_social 
                FROM PROYECTO p 
                INNER JOIN CLIENTE c ON p.codigo_cliente = c.codigo_cliente 
                WHERE p.codigo = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $codigo);
    } else {
        $sql = "SELECT p.*, c.razon_social 
                FROM PROYECTO p 
                INNER JOIN CLIENTE c ON p.codigo_cliente = c.codigo_cliente 
                ORDER BY p.fecha_inicio DESC";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $proyectos = [];
    
    while ($row = $result->fetch_assoc()) {
        $proyectos[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $proyectos
    ]);
}

// Crear nuevo proyecto
function crearProyecto($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $codigo = sanitize($data['codigo']);
    $descripcion = sanitize($data['descripcion']);
    $cuantia = floatval($data['cuantia']);
    $fecha_inicio = sanitize($data['fecha_inicio']);
    $fecha_fin = !empty($data['fecha_fin']) ? sanitize($data['fecha_fin']) : null;
    $codigo_cliente = sanitize($data['codigo_cliente']);
    
    $sql = "INSERT INTO PROYECTO (codigo, descripcion, cuantia, fecha_inicio, fecha_fin, codigo_cliente) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsss", $codigo, $descripcion, $cuantia, $fecha_inicio, $fecha_fin, $codigo_cliente);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Proyecto creado exitosamente',
            'id' => $codigo
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al crear proyecto: ' . $stmt->error
        ]);
    }
}

// Actualizar proyecto
function actualizarProyecto($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $codigo = sanitize($data['codigo']);
    $descripcion = sanitize($data['descripcion']);
    $cuantia = floatval($data['cuantia']);
    $fecha_inicio = sanitize($data['fecha_inicio']);
    $fecha_fin = !empty($data['fecha_fin']) ? sanitize($data['fecha_fin']) : null;
    $codigo_cliente = sanitize($data['codigo_cliente']);
    
    $sql = "UPDATE PROYECTO SET descripcion=?, cuantia=?, fecha_inicio=?, 
            fecha_fin=?, codigo_cliente=? WHERE codigo=?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssss", $descripcion, $cuantia, $fecha_inicio, $fecha_fin, $codigo_cliente, $codigo);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Proyecto actualizado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al actualizar proyecto: ' . $stmt->error
        ]);
    }
}

// Eliminar proyecto
function eliminarProyecto($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $codigo = sanitize($data['codigo']);
    
    $sql = "DELETE FROM PROYECTO WHERE codigo=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $codigo);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Proyecto eliminado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al eliminar proyecto: ' . $stmt->error
        ]);
    }
}
?>