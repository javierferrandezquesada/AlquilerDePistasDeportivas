<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['carrito_reserva'])) {
    header("Location: calendarioReservaTenis.php");
    exit;
}

$reserva = $_SESSION['carrito_reserva'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $idReserva = $reserva['id_reserva'];
        $sqlConfirmar = "UPDATE reservas SET pagado = 1, metodo_pago = 'tarjeta' WHERE id = :id_reserva";
        $stmt = $pdo->prepare($sqlConfirmar);
        $stmt->execute([':id_reserva' => $idReserva]);

        unset($_SESSION['carrito_reserva']);

        echo "<script>
                alert('¡Pago procesado con éxito con Tarjeta!');
                window.location.href = 'calendarioReservaTenis.php';
              </script>";
        exit;
        
    } catch (PDOException $e) {
        echo "Error crítico al confirmar el pago: " . $e->getMessage();
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con Tarjeta</title>
    <link rel="stylesheet" href="../css/pagoTarjeta.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <form method="POST" action="pagoTarjeta.php" id="formulario">
        <div id="texto">
            <i class="fa-solid fa-credit-card" style="font-size: 2.5rem; color: #444; margin-bottom: 10px;"></i>
            <h2>Pago con Tarjeta</h2>
        </div>

        <div class="resumenPago">
            <div>
                <span>Reserva de pista (<?php echo htmlspecialchars($reserva['nombre_pista']); ?>)</span>
                <span><?php echo number_format($reserva['total'], 2, ',', '.'); ?>€</span>
            </div>

            <div style="margin: 5px 0; color: #666; font-size: 0.9rem;">
                <span>Fecha: <?php echo date('d/m/Y', strtotime($reserva['fecha'])); ?></span><br>
                <span>Hora: <?php echo htmlspecialchars($reserva['hora']); ?>hs</span>
            </div>

            <div class="total">
                <span>Total a pagar</span>
                <span><?php echo number_format($reserva['total'], 2, ',', '.'); ?>€</span>
            </div>
        </div>

        <div class="campoEntrada">
            <label for="titular">Nombre del titular</label>
            <input type="text" id="titular" placeholder="Nombre completo" required>
        </div>

        <div class="campoEntrada">
            <label for="numero">Número de tarjeta</label>
            <input type="text" id="numero" placeholder="0000 0000 0000 0000" inputmode="numeric" maxlength="19" required>
        </div>

        <div class="filaDoble">
            <div class="campoEntrada">
                <label for="caducidad">Caducidad</label>
                <input type="text" id="caducidad" placeholder="MM/AA" maxlength="5" required>
            </div>
            <div class="campoEntrada">
                <label for="cvv">CVC/CVV</label>
                <input type="password" id="cvv" placeholder="000" maxlength="3" required>
            </div>
        </div>

        <div id="botonDiv">
            <button id="botonPagar" type="submit">
                Pagar <?php echo number_format($reserva['total'], 2, ',', '.'); ?>€ ahora
            </button>
        </div>

        <div id="enlaces">
            <a href="metodoDePago.php"><i class="fa-solid fa-arrow-left"></i> Volver atrás</a>
        </div>
    </form>
</body>
</html>