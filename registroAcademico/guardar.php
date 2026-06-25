<?php

require_once 'conexion.php';

header('Content-Type: application/json');

$accion = $_POST['accion'] ?? '';

switch ($accion) {

    case 'guardar_alumno':

        $idalumnos = $_POST['id_alumno'] ?? '';

        $nie = $_POST['nie'];
        $apellidos = $_POST['apellidos'];
        $nombres = $_POST['nombres'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $sexo = $_POST['sexo'];
        $direccion = $_POST['direccion'];
        $estado = $_POST['estado'];
        $id_seccion = $_POST['id_seccion'];

        if (!empty($idalumnos)) {

            $stmt = $conn->prepare("
                UPDATE alumnos
                SET
                    nie = ?,
                    apellidos = ?,
                    nombres = ?,
                    fecha_nacimiento = ?,
                    sexo = ?,
                    direccion = ?,
                    estado = ?,
                    id_seccion = ?
                WHERE idalumnos = ?
            ");

            $stmt->bind_param(
                "sssssssii",
                $nie,
                $apellidos,
                $nombres,
                $fecha_nacimiento,
                $sexo,
                $direccion,
                $estado,
                $id_seccion,
                $idalumnos
            );

            $success = $stmt->execute();

            echo json_encode([
                'success' => $success,
                'mensaje' => $success
                    ? 'Alumno actualizado correctamente'
                    : 'Error al actualizar alumno'
            ]);

        } else {

            $stmt = $conn->prepare("
                INSERT INTO alumnos
                (
                    nie,
                    apellidos,
                    nombres,
                    fecha_nacimiento,
                    sexo,
                    direccion,
                    estado,
                    id_seccion
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "sssssssi",
                $nie,
                $apellidos,
                $nombres,
                $fecha_nacimiento,
                $sexo,
                $direccion,
                $estado,
                $id_seccion
            );

            $success = $stmt->execute();

            echo json_encode([
                'success' => $success,
                'mensaje' => $success
                    ? 'Alumno guardado correctamente'
                    : 'Error al guardar alumno'
            ]);
        }

        break;


    case 'eliminar_alumno':

        $idalumnos = $_POST['id_alumno'];

        $stmt = $conn->prepare("
            DELETE FROM alumnos
            WHERE idalumnos = ?
        ");

        $stmt->bind_param("i", $idalumnos);

        $success = $stmt->execute();

        echo json_encode([
            'success' => $success,
            'mensaje' => $success
                ? 'Alumno eliminado correctamente'
                : 'Error al eliminar alumno'
        ]);

        break;


    case 'guardar_seccion':

        $nombre_seccion = $_POST['nombre_seccion'];

        $stmt = $conn->prepare("
            INSERT INTO seccion (nombre_seccion)
            VALUES (?)
        ");

        $stmt->bind_param("s", $nombre_seccion);

        $success = $stmt->execute();

        echo json_encode([
            'success' => $success,
            'mensaje' => $success
                ? 'Sección guardada correctamente'
                : 'Error al guardar sección'
        ]);

        break;


    default:

        echo json_encode([
            'success' => false,
            'mensaje' => 'Acción no válida'
        ]);

        break;
}

$conn->close();

?>