<?php

if($_SERVER["REQUEST_METHOD"]=="post"){
    $nome = $_POST["nome"] ?? "";
    $idade = $_POST["idade"] ?? "";

    echo "o meu nome é $nome e tenho $idade anos"; 

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <from method="post">
    <input type="text">
<br>
    <from method="post">
    <input type="text" name="idade">
    <button>
        enviar
    </button>
    </from
</body>
</html>
