<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 01</title>
</head>

<body>

    <h1>Exercicio 01</h1>
   <form action="" method="post">

    <label for="num1">Numero 1 </label>
    <input type="number" name="num1" required><br><br>

    <label for="num2">Numero 2 </label>
    <input type="number" name="num2" required><br><br>

    <input type="submit" value="Mostrar">
   </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1']; //pegar informação do formulario
    $num2 = $_POST['num2'];
    
    echo "<h3>Os números digitados foram: $num1 e $num2</h3>";
}

?>
</body>
</html>
 