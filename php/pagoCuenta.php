<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago Cuenta Bancaria</title>
    <link rel="stylesheet" href="../css/pagoCuenta.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div id="formulario">
        <div id="texto">
            <i class="fa-solid fa-building-columns" style="font-size: 2.5rem; color: #444; margin-bottom: 10px;"></i>
            <h2>Transferencia Bancaria</h2>
        </div>

        <div id="resumenPago">
            <div>
                <span>Reserva de pista</span>
                <span>20,00€</span>
            </div>
            <div id="total">
                <span>Total a transferir</span>
                <span>20,00€</span>
            </div>
        </div>

        <div class="campoEntrada">
            <label for="titular">Nombre del titular</label>
            <input type="text" id="titular" placeholder="Nombre completo" required>
        </div>

        <div class="campoEntrada">
            <label for="iban">Número de cuenta (IBAN)</label>
            <input type="text" id="iban" placeholder="ES00 0000 0000 0000 0000 0000" required>
        </div>

        <div id="botonDiv">
            <button id="botonPagar">Pagar 20,00€ ahora</button>
        </div>

        <div id="enlaces">
            <a href="metodoDePago.html"><i class="fa-solid fa-arrow-left"></i> Volver atrás</a>
        </div>
    </div>
</body>
</html>