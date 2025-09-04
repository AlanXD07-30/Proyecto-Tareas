<?php

    include "Conexion.php";

    $datos = json_decode(file_get_contents("php://input"),true);
    $titulo = trim($datos['titulo']);

    if(empty($titulo)){
        echo json_encode([
            "success" => false,
            "message" => "El titulo de la tarea no puede estar vacio. "
        ]);
            exit;
    }

    $stmt = $conexion->prepare("INSERT INTO tareas (titulo) VALUES (?)");
    $stmt->bind_param("s",$titulo);

    if($stmt->execute()){
        echo json_encode([
            "success" => true,
            "message" => "Tarea creada correctamente"
        ]);
    }else{
        echo json_encode([
            "success" => false,
            "message" => "Error al crear la tarea:" . $conexion->error
        ]);
    }

    $stmt->close();
    $conexion->close();

    

?>