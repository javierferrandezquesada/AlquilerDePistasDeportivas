<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Cuenta</title>
    <link rel="stylesheet" href="../css/creacionCuenta.css">
</head>
<body>
    <form action="registrarUsuario.php" method="post" id="formulario">

        <div id="texto">
            <h2>Creación De Cuenta</h2>
        </div>

        <div class="contenedorCampos">
            <div class="campoEntrada">
                <label for="Nombre">Nombre:</label>
                <input type="text" name="Nombre" id="Nombre" placeholder="Tu Nombre" required>
            </div>

            <div class="campoEntrada">
                <label for="Apellidos">Apellidos:</label>
                <input type="text" name="Apellidos" id="Apellidos" placeholder="Tus Apellidos" required>
            </div>

            <div class="campoEntrada">
                <label for="Usuario">Usuario:</label>
                <input type="text" name="Usuario" id="Usuario" placeholder="Tu usuario" required>
            </div>

            <div class="campoEntrada">
                <label for="Contraseña">Contraseña:</label> 
                <input type="password" name="Contraseña" id="Contraseña" placeholder="Tu contraseña" required>
            </div>

            <div class="campoEntrada">
                <label for="Email">Email:</label> 
                <input type="email" name="Email" id="Email" placeholder="Tu Email" required>
            </div>
        </div>

        <div id="botonDiv">
            <button id="boton" type="submit">Crear cuenta</button>
        </div>
    </form>
</body>
</html>