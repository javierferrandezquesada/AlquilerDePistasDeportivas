<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['carrito_reserva'])) {
    header("Location: calendarioReservaTenis.php");
    exit;
}

$reserva = $_SESSION['carrito_reserva'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métodos De Pago</title>
    <link rel="stylesheet" href="../css/metodoDePago.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div id="formulario"> 
        <div id="texto">
            <h2>Métodos De Pago</h2>
            <p style="color: #aaa; margin-top: -10px; margin-bottom: 20px; font-size: 0.95rem;">
                Total a pagar: <strong style="color: #fff;"><?php echo number_format($reserva['total'], 2, ',', '.'); ?>€</strong>
            </p>
        </div>

        <div class="campoEntrada">
            <span class="tituloMetodo">Pago por Cuenta Bancaria</span>
            <a href="pagoCuenta.php" class="botonPago">
                <i class="fa-solid fa-building-columns"></i> Pagar con Cuenta
            </a>
        </div>

        <div class="campoEntrada">
            <span class="tituloMetodo">Pago con Tarjeta</span>
            <a href="pagoTarjeta.php" class="botonPago">
                <i class="fa-solid fa-credit-card"></i> Pagar con Tarjeta
            </a>
        </div>

        <div class="campoEntrada">
            <span class="tituloMetodo">Pago Con Apple Pay</span>
            <a href="pagoApple.php" class="botonPago applePay">
                <i class="fa-brands fa-apple"></i> Apple Pay
            </a>
        </div>

        <div class="campoEntrada">
            <span class="tituloMetodo">Pago Con Google Pay</span>
            <a href="pagoGoogle.php" class="botonPago googlePay">
                <i class="fa-brands fa-google-pay"></i> Google Pay
            </a>
        </div>

        <div style="margin-top: 15px; text-align: center; width: 100%;">
            <a href="calendarioReservaTenis.php" style="color: #ff4d4d; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                <i class="fa-solid fa-xmark"></i> Cancelar y volver
            </a>
        </div>
    </div>
</body>
</html>