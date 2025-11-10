<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 05</title>
</head>

<body>

    <h1>Exercicio 05</h1>
   <form action="" method="post">

    <label for="num1">Produto 1 </label>
    <input type="number" name="num1" required><br><br>

    <input type="submit" value="Mostrar">
   </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1']; //pegar informação do formulario
    $produto= $num1 / 3;

    echo "<h3>O resultado do numero digitado é: $produto</h3>";
}

?>
</body>
</html>