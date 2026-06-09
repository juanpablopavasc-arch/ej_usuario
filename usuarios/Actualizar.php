<?php
include("../DB/conexion.php");

if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID de usuario no válido.");
}

$id = $_POST['id'];

$sql = "SELECT * FROM usuario WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$usuario) {
    die("Usuario no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="CSS/estilo.css" />

    <style>
        
body{
    font-family: Arial, sans-serif;
    background-color: #3f6399;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}


form{
    background-color: white;
    padding: 30px;
    border-radius: 12px;
    width: 350px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}


h1{
    text-align: center;
    color: #333;
}


label{
    display: block;
    margin-bottom: 5px;
    color: #444;
    font-weight: bold;
}


input[type="text"],
input[type="email"]{
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}


button{
    width: 100%;
    padding: 12px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}


button:hover{
    background-color: #0056b3;
}
        </style>
</head>
<body>
    <form action="procesar_actualizacion.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <label for="Nombre">Nombre:</label>
        <input type="text" id="Nombre" name="Nombre" 
               value="<?= htmlspecialchars($usuario['Nombre']) ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" 
               value="<?= htmlspecialchars($usuario['email']) ?>" required><br><br>

        <button type="submit">Actualizar Usuario</button>
    </form>
</body>
</html>