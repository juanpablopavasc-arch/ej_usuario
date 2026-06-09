<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/estilo.css" />

    <style>
        /* Estilo general */
body{
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #6dd5ed, #2193b0);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

/* Título */
h1{
    color: white;
    font-size: 50px;
    margin-bottom: 10px;
}

/* Texto */
p{
    color: white;
    font-size: 20px;
    margin-bottom: 30px;
}

/* Botón */
button{
    background-color: white;
    color: #2193b0;
    border: none;
    padding: 12px 25px;
    font-size: 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

/* Efecto hover */
button:hover{
    background-color: #1b7c94;
    color: white;
    transform: scale(1.05);
}
     </style>
</head>
<body>
    <h1>Bienvenido</h1>
    <p>Este es un simple ejemplo de una página web en PHP.</p>

    <a href="usuarios/lista.php"><button>Usuarios</button></a>
</body>
</html>