<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 2.2</title>
</head>

<body>

    <h1>Exercicio 2.2</h1>
   <form action="" method="post">

    <label for="num1">Produto 1 </label>
    <input type="number" name="num1" required><br><br>

    <input type="submit" value="Mostrar">
   </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1']; //pegar informação do formulario
    $produto= $num1 * 30/100 + $num1;
    
    echo "<h3>O resultado junto do acréscimo é de: $produto</h3>";
}

?>
</body>