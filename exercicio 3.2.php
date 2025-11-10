<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 3.2</title>
</head>

<body>

    <h1>Exercicio 3.2</h1>
   <form action="" method="post">
    <label for="num1">Numero </label>
    <input type="number" name="num1" required><br><br>
    <input type="submit" value="Mostrar">

   </form>
   
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"]; //pegar informação do formulario
 
    $adicao= $num1 + 1;
    $subtracao= $num1 - 1;
 
    echo "<h3>O numero sucessor é: $adicao</h3>";
    echo "<h3>O numero antecessor é: $subtracao</h3>";
}
 
?>
</body>
</html>