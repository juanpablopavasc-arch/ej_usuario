<?php

include("../DB/conexion.php");

if($_POST) {
  $sql = "INSERT INTO usuario
  (Nombre, email)
  VALUES (?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$_POST['Nombre'],
                  $_POST['email']]);

    header("location: ../index.php");
}
