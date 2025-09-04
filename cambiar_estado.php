<?php 

    include "Conexion.php";

    $datos = json_decode(file_get_contents("php://input"), true);

    if(!$datos || !isset($datos['id']) || !isset($datos['estado'])){
        echo json_encode([
            "success" => false,
            "message" => "Datos invalidos"
        ]);
        exit;
    }

    $id = intval ($datos['id']);
    $estado = $datos ['estado'] === 'pendiente' ? 'completada' : 'pendiente';

    $sql = "UPDATE tareas SET estado = '$estado' WHERE id = $id";
    if($conexion->query($sql)){
        echo json_encode([
            "success" => true,
            "message" => "Estado cambiado correctamente"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error al cambiar el estado: " . $conexion->error
        ]);
    }

?>