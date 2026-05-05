<?php
require_once "conexion.php";
//recoger variables de formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_completo = $_POST["nombre_completo"] ?? "";
    $email = $_POST["email"] ?? "";
    $telefono = $_POST["telefono"] ?? "";
    $fecha_nacimiento = $_POST["fecha_nacimiento"] ?? "";
    $genero = $_POST["genero"] ?? "";
    $pais = $_POST["pais"] ?? "";

    // VALIDACIONES checkbox (especial)
    if(empty($nombre_completo)||empty($email)||empty($telefono)){
        die("los campos deben estar llenos");
    }


    $terminos = isset($_POST["terminos"]);
    //para recoger los errores en un array
    $errores = [];
    //valido nombre
    if (strlen(trim($nombre_completo)) < 3) {
        die("el nombre debetenr 3 carcteres minimos");
        $errores["nombre_completo"] = "Nombre debe tener minimo 3 caracteres";
        //tambien podría hacerlo con die("Nombre debe tener minimo 3 letras")
    }
    //valido email con el filter_var
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores["email"] = "El correo no es válido";
        //tambien con die("Correo no válido")
    }
    //valido telefono con preg_match
    if (!empty($telefono) && !preg_match("/^[0-9]{9,15}$/", $telefono)) {
        $errores["telefono"] = "El teléfono solo debe tener números";

    }
    //valido fecha nacimiento
    if (empty($fecha_nacimiento)||($fecha_nacimiento > date())) {
        $errores["fecha_nacimiento"] = "La fecha nacimiento obligatoria";

    }
    //valido genero
    if (empty($genero)) {
        $errores["genero"] = "Debes seleccionar un género";
    }
    //valido pais
    if (empty($pais)) {
        $errores["pais"] = "Debes seleccionar un país";
    }

    //valido terminos q esté marcado
    if ((!$terminos)) {
        $errores["terminos"] = "Debes aceptar términos y condiciones";
    }

    //ahora ya si todo es correcto errores[] estará vacio y introduzco en base dedatos
    if (empty($errores)) {
        
        $sql = "insert into usuarios (nombre_completo, email, telefono, fecha_nacimiento, genero, pais) 
        VALUES(?,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
// $conn--->>>> $stmt->bind_params(ssssissss,$nombre,$email,$apeel,$numero,....);
//$stmt->execute();
        $stmt->execute([$nombre_completo, $email, $telefono, $fecha_nacimiento, $genero, $pais]);
        
        echo "<p style='color:green;'>Usuario guardado  correctamente</p>";
        echo "<a href='index.html'>Volver al formulario</a>";


    } else {
        foreach ($errores as $error) {
            echo "p style='color:red;'> $error</p>";
        }
    }
}
?>