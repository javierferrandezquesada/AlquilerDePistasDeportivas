<?php
include 'conexion.php';

if ($_POST) {
    
    $nombre = isset($_POST["Nombre"]) ? $_POST["Nombre"] : null;
    $apellidos = isset($_POST["Apellidos"]) ? $_POST["Apellidos"] : null;
    $usuario = isset($_POST["Usuario"]) ? $_POST["Usuario"] : null;
    $email = isset($_POST["Email"]) ? $_POST["Email"] : null;
    $password = isset($_POST["Contraseña"]) ? $_POST["Contraseña"] : null;


    $values = [
        ":nombre"    => $nombre,
        ":apellidos" => $apellidos,
        ":usuario"   => $usuario,
        ":password"  => $password,
        ":email"     => $email
    ];

    try {
        
        $sql = "INSERT INTO usuarios (nombre, apellidos, usuario, password, email, rol) 
                VALUES (:nombre, :apellidos, :usuario, :password, :email, 'usuario')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);

        echo "<script>
                alert('¡Cuenta creada con éxito! Ya puedes iniciar sesión.');
                window.location.href = '../html/inicioSesion.html';
              </script>";

    } catch(PDOException $e) {
        echo "<p style='color: red;'>Error al registrar la cuenta: " . $e->getMessage() . "</p>";
    }

} 
?>