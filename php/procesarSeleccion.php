<?php
session_start();
include 'conexion.php';

$idPista = isset($_GET['pista']) ? (int)$_GET['pista'] : null;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;
$hora = isset($_GET['hora']) ? $_GET['hora'] : null;

if ($idPista && $fecha && $hora) {
    try {
        $sqlCheck = "SELECT id FROM reservas WHERE id_pista = :id_pista AND fecha = :fecha AND hora_inicio = :hora";
        $valuesCheck = [
            ':id_pista' => $idPista,
            ':fecha' => $fecha,
            ':hora' => $hora
        ];
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->execute($valuesCheck);

        if ($stmtCheck->fetch()) {
            header("Location: calendarioReservaTenis.php?status=ya_reservado");
            exit;
        }

        $sql = "SELECT nombre, precio_hora FROM pistas WHERE id = :id";
        $valuesPista = [
            ':id' => $idPista
        ];
        $stmt = $pdo->prepare($sql);
        $stmt->execute($valuesPista);
        $pista = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pista) {
            $hora_fin = date('H:i:s', strtotime($hora . ' +1 hour'));
            $idUsuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 1; 

            $sqlInsert = "INSERT INTO reservas (id_usuario, id_pista, fecha, hora_inicio, hora_fin, metodo_pago, pagado, precio_total) 
                          VALUES (:id_usuario, :id_pista, :fecha, :hora_inicio, :hora_fin, 'tarjeta', 0, :precio_total)";
            $valuesInsert = [
                ':id_usuario' => $idUsuario,
                ':id_pista' => $idPista,
                ':fecha' => $fecha,
                ':hora_inicio' => $hora,
                ':hora_fin' => $hora_fin,
                ':precio_total' => $pista['precio_hora']
            ];
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute($valuesInsert);

            $_SESSION['carrito_reserva'] = [
                'id_reserva' => $pdo->lastInsertId(), 
                'id_pista' => $idPista,
                'nombre_pista' => $pista['nombre'],
                'fecha' => $fecha,
                'hora' => $hora,
                'total' => $pista['precio_hora'] 
            ];
            
            header("Location: metodoDePago.php");
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
}

header("Location: calendarioReservaTenis.php");
exit;