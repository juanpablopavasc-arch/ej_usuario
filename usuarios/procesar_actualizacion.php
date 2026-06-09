<?php
include("../DB/conexion.php");

if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID de usuario no válido.");
}

$id = $_POST['id'];
$nombre = $_POST['Nombre'];
$email = $_POST['email'];

$sql = "UPDATE usuario SET Nombre = ?, email = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$Nombre, $email, $id]);

header("Location: lista.php");
exit();
?>  