<?php

require_once 'conexion.php';

header('Content-Type: application/json');

$accion = $_GET['accion'] ?? '';

switch($accion){

    case 'obtener_secciones':

        $resultado = $obcon->query(
            "SELECT * FROM seccion ORDER BY nombre_seccion"
        );

        $secciones = [];

        while($fila = $resultado->fetch_assoc()){

            $secciones[] = [
                'id_seccion' => $fila['idseccion'],
                'nombre_seccion' => $fila['nombre_seccion']
            ];
        }

        echo json_encode([
            'success'=>true,
            'secciones'=>$secciones
        ]);

    break;

    case 'obtener_alumno':
        $idalumnos = $_GET['id_alumno'];

        $stmt = $conn->prepare("
      SELECT *FROM alumnos WHERE idalumnos = ?"
      );

$stmt->bind_param("i", $idalumnos);
$stmt->execute();

$resultado = $stmt->get_result();
$alumno = $resultado->fetch_assoc();

echo json_encode([
    'success' => true,
    'alumno' => $alumno
]);

$stmt->close();

break;


    case 'obtener_alumnos':

        $sql = "SELECT * FROM alumnos";

        if(!empty($_GET['id_seccion'])){
            $id = intval($_GET['id_seccion']);
            $sql .= " WHERE id_seccion = $id";
        }

        $sql .= " ORDER BY apellidos";

        $resultado = $obcon->query($sql);

        $alumnos = [];

        while($fila = $resultado->fetch_assoc()){

            $alumnos[] = [
                'id_alumno'=>$fila['idalumnos'],
                'nie'=>$fila['nie'],
                'apellidos'=>$fila['apellidos'],
                'nombres'=>$fila['nombres'],
                'fecha_nacimiento'=>$fila['fecha_nacimiento'],
                'edad'=>$fila['edad'],
                'sexo'=>$fila['sexo'],
                'direccion'=>$fila['direccion'],
                'estado'=>$fila['estado'],
                'id_seccion'=>$fila['id_seccion']
            ];
        }

        echo json_encode([
            'success'=>true,
            'alumnos'=>$alumnos
        ]);

    break;


    case 'obtener_alumno':

        $id = intval($_GET['id_alumno']);

        $stmt = $obcon->prepare(
            "SELECT * FROM alumnos WHERE idalumnos=?"
        );

        $stmt->bind_param("i",$id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if($resultado->num_rows){

            $fila = $resultado->fetch_assoc();

            echo json_encode([
                'success'=>true,
                'alumno'=>[
                    'id_alumno'=>$fila['idalumnos'],
                    'nie'=>$fila['nie'],
                    'apellidos'=>$fila['apellidos'],
                    'nombres'=>$fila['nombres'],
                    'fecha_nacimiento'=>$fila['fecha_nacimiento'],
                    'edad'=>$fila['edad'],
                    'sexo'=>$fila['sexo'],
                    'direccion'=>$fila['direccion'],
                    'estado'=>$fila['estado'],
                    'id_seccion'=>$fila['id_seccion']
                ]
            ]);
        }

    break;
}

?>