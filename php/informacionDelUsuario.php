<?php
session_start();
include 'conexion.php';

$loginCorrecto = false;
$rolUsuario = 'usuario';
$usuarioLogeado = null;
$datos = []; 

if (isset($_SESSION['usuario'])) {
    $loginCorrecto = true;
    $usuarioLogeado = $_SESSION['usuario'];
    $rolUsuario = $_SESSION['rol'];
    $idUsuario = $_SESSION['id_usuario'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_datos'])) {
        $nuevoUser = trim($_POST['usuario_input']);
        $nuevoNom = trim($_POST['nombre_input']);
        $nuevoApe = trim($_POST['apellidos_input']);
        $nuevoEmail = trim($_POST['email_input']);

        if (empty($nuevoUser) || empty($nuevoNom) || empty($nuevoApe) || empty($nuevoEmail)) {
            echo "<script>
                    alert('Error: No puedes dejar ningún campo vacío.');
                    window.location.href = 'informacionDelUsuario.php';
                  </script>";
            exit;
        }

        $sql_update = "UPDATE usuarios SET usuario = :u, nombre = :n, apellidos = :a, email = :e WHERE id = :id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([
            ':u' => $nuevoUser,
            ':n' => $nuevoNom,
            ':a' => $nuevoApe,
            ':e' => $nuevoEmail,
            ':id' => $idUsuario
        ]);

        $_SESSION['usuario'] = $nuevoUser;
        $usuarioLogeado = $nuevoUser;
        
        echo "<script>
                alert('¡Datos actualizados correctamente!');
                window.location.href = 'informacionDelUsuario.php';
              </script>";
        exit;
    }

    $sql = "SELECT * FROM usuarios WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $idUsuario]);
    $datos = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    header("Location: ../html/inicioSesion.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del Usuario</title>
    <link rel="stylesheet" href="../css/informacionDelUsuario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div id="logodiv"><img src="../img/Logo.jpg" id="logo" alt=""></div>
        
        <svg id="iconoMenu" fill="#000000" version="1.1" id="Layer_1" xmlns:x="&ns_extend;" xmlns:i="&ns_ai;" xmlns:graph="&ns_graphs;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="64px" height="64px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata> <sfw xmlns="&ns_sfw;"> <slices> </slices> <slicesourcebounds width="505" height="984" bottomleftorigin="true" x="0" y="-552"> </slicesourcebounds> </sfw> </metadata> <g> <g> <g> <path d="M20,5H4C3.4,5,3,4.6,3,4s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,5,20,5z"></path> </g> </g> <g> <g> <path d="M20,21H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,21,20,21z"></path> </g> </g> <g> <g> <path d="M20,13H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,13,20,13z"></path> </g> </g> </g> </g></svg>
        
        <nav id="navegacion">
            <div><a class="enlace" href="index.php">INICIO</a></div>
            <div><a class="enlace" href="reserva.php">RESERVA DE PISTAS</a></div>
            <div><a class="enlace" href="competiciones.php">COMPETICIONES</a></div>
            <div><a class="enlace" href="historialReservas.php">HISTORIAL DE RESERVAS</a></div>
            <div><a class="enlace" href="contacto.php">CONTACTO</a></div>
            
            <div class="zonaUsuario">
                <?php
                if ($loginCorrecto) {
                    if ($rolUsuario === 'admin') {
                        echo "<a class='enlace' href='panelAdministrador.php'><i class='fa-solid fa-gear'></i> Panel Admin</a>";
                    } 
                    else {
                        echo "<a class='enlace' href='informacionDelUsuario.php'><i class='fa-solid fa-address-card'></i> Mis Datos (" . htmlspecialchars($usuarioLogeado) . ")</a>";
                    }
                    echo "<a class='enlace enlaceLogout' href='cerrarSesion.php'><i class='fa-solid fa-right-from-bracket'></i> Salir</a>";
                } else {
                    echo "<a class='enlace' href='../html/inicioSesion.html'><i class='fa-solid fa-user'></i></a>";
                }
                ?>
            </div>
        </nav>
    </header>

    <section id="seccionInfo">
        <div id="contenedorPrincipal">
            <h2>INFORMACIÓN DEL USUARIO</h2>

            <div id="wrapperResponsivo">
                <div id="contenedorIcono">
                    <i class="fa-solid fa-user"></i>
                </div>

                <form id="contenedorDatos" action="informacionDelUsuario.php" method="POST">
                    <div class="datosUsuario">
                        <span>Usuario</span>
                        <div class="cajaInfo">
                            <input type="text" name="usuario_input" value="<?php echo htmlspecialchars($datos['usuario'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="datosUsuario">
                        <span>Nombre</span>
                        <div class="cajaInfo">
                            <input type="text" name="nombre_input" value="<?php echo htmlspecialchars($datos['nombre'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="datosUsuario">
                        <span>Apellidos</span>
                        <div class="cajaInfo">
                            <input type="text" name="apellidos_input" value="<?php echo htmlspecialchars($datos['apellidos'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="datosUsuario">
                        <span>Correo Electrónico</span>
                        <div class="cajaInfo">
                            <input type="email" name="email_input" value="<?php echo htmlspecialchars($datos['email'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="datosUsuario">
                        <span>Contraseña</span>
                        <div class="cajaInfo">*******</div>
                    </div>
                    
                    <button type="submit" name="guardar_datos" id="botonEditarPerfil">GUARDAR CAMBIOS</button>
                </form>
            </div>
        </div>
    </section>

    <footer id="pieDePagina">
        <div id="footerDivPrincipal">
            <div class="columnasFooter">
                <h3>Nuestras Pistas</h3>
                <ul>
                    <li><a href="calendarioReservaTenis.php">Tenis</a></li>
                    <li><a href="calendarioReservaPadel.php">Pádel</a></li>
                    <li><a href="calendarioReservaFutbol.php">Fútbol</a></li>
                </ul>
            </div>

            <div class="columnasFooter">
                <h3>Club</h3>
                <ul>
                    <li><a href="index.php">Sobre nosotros</a></li>
                    <li><a href="competiciones.php">Competiciones</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </div>

            <div class="columnasFooter">
                <h3>Redes Sociales</h3>
                <ul>
                    <li><a href="">Instagram</a></li>
                    <li><a href="">Facebook</a></li>
                    <li><a href="">Twitter (X)</a></li>
                </ul>
            </div>

            <div class="columnasFooter">
                <h3>Legal</h3>
                <ul>
                    <li><a href="">Política de Privacidad</a></li>
                    <li><a href="">Términos de Servicio</a></li>
                </ul>
            </div>
        </div>

        <hr id="lineaDivisoria">

        <div id="finalFooter">
            <p>2026 © Tu Club Deportivo. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>