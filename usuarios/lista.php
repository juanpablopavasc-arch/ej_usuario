<?php
include("../DB/conexion.php");

$sql = "SELECT * FROM usuario";
$result = $pdo->query($sql);
$usuarios = $result->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/estilo.css" />

    <style>
    
body{
    font-family: Arial, Helvetica, sans-serif;
    background: #5a0cd8;
    margin: 0;
    padding: 20px;
}


h1{
    text-align: center;
    color: #333;
}


a button{
    background: #0bcaca;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 15px;
}

a button:hover{
    background: #9b12ad;
}


table{
    width: 100%;
    border-collapse: collapse;
    background: white;
}


th{
    background: #333;
    color: white;
    padding: 12px;
}


td{
    padding: 10px;
    text-align: center;
    border: 1px solid #bf18c5;
}


tr:nth-child(even){
    background: #e9e9e9;
}


input[type="submit"]{
    padding: 7px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
}


form:first-child input[type="submit"]{
    background: #2196F3;
}

form:first-child input[type="submit"]:hover{
    background: #0b7dda;
}


form:last-child input[type="submit"]{
    background: #9f08bd;
}

form:last-child input[type="submit"]:hover{
    background: #006797;
}
        </style>
</head>
<body>
    <h1>Usuarios</h1>
    <a href="crear.php"><button>Crear usuario</button></a>
    <table border=1>
        <tr>
            <td>Nombre</td>
            <td>Correo</td>
            <td>Acciones</td>
        </tr>
        <?php foreach($usuarios as $u): ?>
            <tr>
            <td><?= $u['Nombre'] ?></td>
            <td><?= $u['email'] ?></td>
            <td>
                <form action="actualizar.php" method="post">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <input type="submit" value="Editar">
                </form>
                <form action="eliminar.php" method="post">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <input type="submit" value="Eliminar">
                </form>
            </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
