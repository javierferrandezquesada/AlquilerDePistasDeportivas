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
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competiciones</title>
    <link rel="stylesheet" href="../css/informacionDelUsuario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div id="logodiv"><img src="../img/Logo.jpg" id="logo" alt=""></div>
        <svg id="iconoMenu" fill="#000000" version="1.1" id="Layer_1" xmlns:x="&amp;ns_extend;" xmlns:i="&amp;ns_ai;" xmlns:graph="&amp;ns_graphs;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="64px" height="64px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata> <sfw xmlns="&amp;ns_sfw;"> <slices> </slices> <slicesourcebounds width="505" height="984" bottomleftorigin="true" x="0" y="-552"> </slicesourcebounds> </sfw> </metadata> <g> <g> <g> <path d="M20,5H4C3.4,5,3,4.6,3,4s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,5,20,5z"></path> </g> </g> <g> <g> <path d="M20,21H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,21,20,21z"></path> </g> </g> <g> <g> <path d="M20,13H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,13,20,13z"></path> </g> </g> </g> </g></svg>
        <nav id="navegacion">
            <div><a class="enlace" href="index.php">INICIO</a></div>
            <div><a class="enlace" href="reserva.php">RESERVA DE PISTAS</a></div>
            <div><a class="enlace" href="competiciones.php">COMPETICIONES</a></div>
            <div><a class="enlace" href="historialReservas.php">HISTORIAL DE RESERVAS</a></div>
            <div><a class="enlace" href="contacto.php">CONTACTO</a></div>
        </nav>

        <div class="zonaUsuario">
            <?php
            if ($loginCorrecto) {
                if ($rolUsuario === 'admin') {
                    echo "<a class='enlace' href='panelAdministrador.php'><i class='fa-solid fa-gear'></i> Panel Admin</a>";
                } 
                else {
                    echo "<a class='enlace' href='informacionDelUsuario.php'><i class='fa-solid fa-address-card'></i> Mis Datos (" . $usuarioLogeado . ")</a>";
                }
            } else {
                echo "<a class='enlace' href='../html/inicioSesion.html'><i class='fa-solid fa-user'></i></a>";
            }
            ?>
        </div>
    </header>

    <section id="seccionInfo">
        <div id="contenedorPrincipal">
            <h2>INFORMACIÓN DEL USUARIO</h2>

            <div id="wrapperResponsivo">
                <div id="contenedorIcono">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div id="contenedorDatos">
                    <div class="datosUsuario">
                        <span>Usuario</span>
                        <div class="cajaInfo">juanp_26</div>
                    </div>

                    <div class="datosUsuario">
                        <span>Nombre</span>
                        <div class="cajaInfo">Juan</div>
                    </div>

                    <div class="datosUsuario">
                        <span>Apellidos</span>
                        <div class="cajaInfo">Pérez García</div>
                    </div>

                    <div class="datosUsuario">
                        <span>Correo Electrónico</span>
                        <div class="cajaInfo">juan.perez@gmail.com</div>
                    </div>

                    <div class="datosUsuario">
                        <span>Contraseña</span>
                        <div class="cajaInfo">*******</div>
                    </div>
                    
                    <button id="botonEditarPerfil">EDITAR PERFIL</button>
                </div>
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