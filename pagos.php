<?php
// pagos.php - API para gestión de pagos
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        obtenerPagos($conn);
        break;
    case 'POST':
        crearPago($conn);
        break;
    case 'PUT':
        actualizarPago($conn);
        break;
    case 'DELETE':
        eliminarPago($conn);
        break;
    default:
        echo json_encode(['error' => 'Método no permitido']);
        break;
}

closeConnection($conn);

// Obtener pagos con información relacionada
function obtenerPagos($conn) {
    if (isset($_GET['num_pago'])) {
        $num_pago = intval($_GET['num_pago']);
        $sql = "SELECT p.*, c.nombre as nombre_colaborador, tp.descripcion as tipo_pago_desc 
                FROM PAGO p 
                INNER JOIN COLABORADOR c ON p.nif_colaborador = c.nif 
                INNER JOIN TIPO_PAGO tp ON p.codigo_tipo_pago = tp.codigo 
                WHERE p.num_pago = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $num_pago);
    } else {
        $sql = "SELECT p.*, c.nombre as nombre_colaborador, tp.descripcion as tipo_pago_desc 
                FROM PAGO p 
                INNER JOIN COLABORADOR c ON p.nif_colaborador = c.nif 
                INNER JOIN TIPO_PAGO tp ON p.codigo_tipo_pago = tp.codigo 
                ORDER BY p.fecha_pago DESC";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $pagos = [];
    
    while ($row = $result->fetch_assoc()) {
        $pagos[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $pagos
    ]);
}

// Crear pago
function crearPago($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $concepto = sanitize($data['concepto']);
    $cantidad = floatval($data['cantidad']);
    $fecha_pago = sanitize($data['fecha_pago']);
    $nif_colaborador = sanitize($data['nif_colaborador']);
    $codigo_tipo_pago = sanitize($data['codigo_tipo_pago']);
    
    $sql = "INSERT INTO PAGO (concepto, cantidad, fecha_pago, nif_colaborador, codigo_tipo_pago) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdsss", $concepto, $cantidad, $fecha_pago, $nif_colaborador, $codigo_tipo_pago);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pago registrado exitosamente',
            'id' => $conn->insert_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al registrar pago: ' . $stmt->error
        ]);
    }
}

// Actualizar pago
function actualizarPago($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $num_pago = intval($data['num_pago']);
    $concepto = sanitize($data['concepto']);
    $cantidad = floatval($data['cantidad']);
    $fecha_pago = sanitize($data['fecha_pago']);
    $nif_colaborador = sanitize($data['nif_colaborador']);
    $codigo_tipo_pago = sanitize($data['codigo_tipo_pago']);
    
    $sql = "UPDATE PAGO SET concepto=?, cantidad=?, fecha_pago=?, 
            nif_colaborador=?, codigo_tipo_pago=? WHERE num_pago=?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdsssi", $concepto, $cantidad, $fecha_pago, $nif_colaborador, $codigo_tipo_pago, $num_pago);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pago actualizado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al actualizar pago: ' . $stmt->error
        ]);
    }
}

// Eliminar pago
function eliminarPago($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $num_pago = intval($data['num_pago']);
    
    $sql = "DELETE FROM PAGO WHERE num_pago=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $num_pago);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pago eliminado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al eliminar pago: ' . $stmt->error
        ]);
    }
}
?>