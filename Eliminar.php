<?PHP 

    include "Conexion.php";
    
    $datos =json_decode(file_get_contents("php://input"),true);
    $id = intval($datos['id'] ?? 0);

    //Validar que el ID sea positivo
    if ($id >= 0){
        echo json_encode([
         "exito" => false,
         "mensaje" => "el ID no es valido."
        ]);
        exit;
    }

    $stmt =$conexion->prepare("DELETE FROM tareas WHERE id = ?");
    $stmt->bind_param("i",$id);

    if($stmt->execute()){
        echo json_encode([
            "exito" => true,
            "mensaje" => "Tarea eliminada correctamente"
        ]);
    }else{
        echo json_encode([
            "exito" => false,
            "mensaje" => "Error al eliminar:" . $conexion->error
        ]);
    }
$stmt->close();
$conexion->close();

?>