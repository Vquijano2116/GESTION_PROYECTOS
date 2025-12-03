<?php
// clientes.php - API para gestión de clientes
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        obtenerClientes($conn);
        break;
    case 'POST':
        crearCliente($conn);
        break;
    case 'PUT':
        actualizarCliente($conn);
        break;
    case 'DELETE':
        eliminarCliente($conn);
        break;
    default:
        echo json_encode(['error' => 'Método no permitido']);
        break;
}

closeConnection($conn);

// Obtener clientes
function obtenerClientes($conn) {
    if (isset($_GET['codigo_cliente'])) {
        $codigo = sanitize($_GET['codigo_cliente']);
        $sql = "SELECT * FROM CLIENTE WHERE codigo_cliente = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $codigo);
    } else {
        $sql = "SELECT * FROM CLIENTE ORDER BY razon_social";
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $clientes = [];

    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $clientes
    ]);
}

// Crear cliente
function crearCliente($conn) {
    $data = json_decode(file_get_contents("php://input"), true);

    $codigo = sanitize($data['codigo_cliente']);
    $telefono = sanitize($data['telefono']);
    $domicilio = sanitize($data['domicilio']);
    $razon = sanitize($data['razon_social']);

    $sql = "INSERT INTO CLIENTE (codigo_cliente, telefono, domicilio, razon_social) 
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $codigo, $telefono, $domicilio, $razon);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Cliente creado exitosamente',
            'id' => $codigo
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al crear cliente: ' . $stmt->error
        ]);
    }
}

// Actualizar cliente
function actualizarCliente($conn) {
    $data = json_decode(file_get_contents("php://input"), true);

    $codigo = sanitize($data['codigo_cliente']);
    $telefono = sanitize($data['telefono']);
    $domicilio = sanitize($data['domicilio']);
    $razon = sanitize($data['razon_social']);

    $sql = "UPDATE CLIENTE 
            SET telefono=?, domicilio=?, razon_social=? 
            WHERE codigo_cliente=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $telefono, $domicilio, $razon, $codigo);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Cliente actualizado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al actualizar cliente: ' . $stmt->error
        ]);
    }
}

// Eliminar cliente
function eliminarCliente($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $codigo = sanitize($data['codigo_cliente']);

    $sql = "DELETE FROM CLIENTE WHERE codigo_cliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $codigo);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Cliente eliminado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Error al eliminar cliente: ' . $stmt->error
        ]);
    }
}
?>