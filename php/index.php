<?php
session_start();
include 'conexion.php';

$loginCorrecto = false;
$rolUsuario = 'usuario';
$usuarioLogeado = null;

if (isset($_SESSION['usuario'])) {
    $loginCorrecto = true;
    $usuarioLogeado = $_SESSION['usuario'];
    $rolUsuario = $_SESSION['rol'];
} 

elseif ($_POST && !empty($_POST["Usuario"]) && !empty($_POST["Contraseña"])) {
    $usuarioInput = $_POST["Usuario"];
    $passwordInput = $_POST["Contraseña"];

    try {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":usuario" => $usuarioInput,
            ":password" => $passwordInput 
        ]);
        
        $usuarioEncontrado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuarioEncontrado) {
            $loginCorrecto = true;
            $usuarioLogeado = $usuarioEncontrado['usuario'];
            $rolUsuario = $usuarioEncontrado['rol'];
            
            $_SESSION['id_usuario'] = $usuarioEncontrado['id'];
            $_SESSION['usuario'] = $usuarioEncontrado['usuario'];
            $_SESSION['rol'] = $usuarioEncontrado['rol'];
            
        } else {
            echo "<script>
                    alert('Usuario o contraseña incorrectos.');
                    window.location.href = '../html/inicioSesion.html';
                  </script>";
            exit;
        }
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="../css/index.css">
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
             

    </header>

    <section id="primeraParte">
        <div id="textoTenis">
            <p id="tenis">TENIS</p>
            <p id="disfruta">Disfruta de la mejor experiencia de juego en nuestras pistas de tenis profesionales. Diseñadas para ofrecer un bote perfecto y cuidar tus articulaciones, nuestras instalaciones están preparadas tanto para entrenamientos intensos como para partidos amistosos. Reserva tu espacio y demuestra tu mejor nivel en un entorno exclusivo pensado por y para apasionados de la raqueta.</p>
            <a href="calendarioReservaTenis.php"><button id="boton1" type="submit">Reserva ya!</button></a>
        </div>
        <div id="imgTenisDiv">
            <img id="imgtenis" src="../img/tenis1.jpg" alt="">
        </div>
        
    </section>
    <section id="segundaParte">
        <div id="imgTenisDiv">
            <img id="imgtenis" src="../img/padel.jpg" alt="">
        </div>
        <div id="textoPadel">
            <p id="padel">PADEL</p>
            <p id="vive">Vive la intensidad del pádel en nuestras pistas panorámicas de última generación. Con un césped monofilamento de alta densidad que garantiza un desplazamiento fluido y paredes de cristal templado de máxima visibilidad, nuestras instalaciones son el punto de encuentro perfecto para mejorar tu bandeja o disfrutar de un partido con amigos. Únete a nuestra comunidad y siente la pasión en cada punto</p>
            <a id="enlacePadel" href="calendarioReservaPadel.php"><div id="botondiv"><button id="boton2" type="submit">Reserva ya!</button></div></a>
        </div>
        
    </section>

    <section id="terceraParte">
        <div id="textoFutbol">
            <p id="futbol">FUTBOL</p>
            <p id="disfruta">Siente la emoción del deporte rey en nuestras pistas de césped artificial de última generación. Diseñadas para ofrecer un rodaje de balón fluido y una amortiguación superior, nuestras canchas te permiten jugar con máxima intensidad reduciendo el riesgo de lesiones.Ya sea para un torneo competitivo, un entrenamiento de equipo o una "pachanga" entre amigos, ponemos a tu disposición un entorno de alto nivel con iluminación profesional y mantenimiento diario.</p>
            <a href="calendarioReservaFutbol.php"><button id="boton3" type="submit">Reserva ya!</button></a>
        </div>
        <div id="imgFutbolDiv">
            <img id="imgfutbol" src="../img/futbol.jpg" alt="">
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