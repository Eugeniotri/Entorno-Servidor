<?php

$host = "localhost";
$dbname = "practica_formulario_db";
$user = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die ( "Error de conexión: " . $e->getMessage());
}


$conn= new mysqli($host,$user,$password,$dbname);
if($conn->connect_Error){
    die("Error de conexion" . $conn->connect_Error)

}else{"conexion correcta";}