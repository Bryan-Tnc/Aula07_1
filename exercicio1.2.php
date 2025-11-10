<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 1.2</title>
</head>

<body>

    <h1>Exercicio 1.2</h1>
   <form action="" method="post">

    <label for="num1">Numero 1 </label>
    <input type="number" name="num1" required><br><br>
 
    <label for="num2">Numero 2 </label>
    <input type="number" name="num2" required><br><br>
 
    <input type="submit" value="Mostrar">
   </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"]; //pegar informação do formulario
    $num2 = $_POST["num2"];

    $soma= $num1 + $num2;
    $subtracao = $num1 - $num2;
    $multiplicacao = $num1 * $num2;
    $divisao = $num1 / $num2;
 
    echo "<h3>A soma dos números digitados é: $soma</h3>";
    echo "<h3>A subtração dos números digitados é: $subtracao</h3>";
    echo "<h3>A multiplicação dos números digitados é: $multiplicacao</h3>";
    echo "<h3>A divisão dos números digitados é: $divisao</h3>";
}
 
?>
</body>
</html>