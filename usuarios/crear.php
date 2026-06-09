<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/estilo.css" />

    <style>
        
body{
    font-family: Arial, sans-serif;
    background-color: #14879b;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}


form{
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
    width: 320px;
}


label{
    font-size: 16px;
    font-weight: bold;
    color: #333;
}


input{
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #2365bd;
    border-radius: 5px;
    font-size: 14px;
}


button{
    width: 100%;
    padding: 10px;
    background-color: #4d2be2;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}


button:hover{
    background-color: #061958;
}
        </style>
</head>
<body>
    <form action="procesoCrear.php" method="POST">
        <label for="Nombre">Nombre:</label>
        <input type="text" id="Nombre" name="Nombre" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Crear Usuario</button>
    </form>
</body>
</html>