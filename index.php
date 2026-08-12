<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estacionamento</title>
</head>

<body>

<h2>Sistema de Estacionamento</h2>

<form method="post">

    <label>Quantas horas o carro ficará?</label>
    <input type="number" name="horas" min="0" required>

    <br><br>

    <label>Quantos minutos adicionais?</label>
    <input type="number" name="minutos" min="0" max="59" value="0">

    <br><br>

    <input type="submit" value="Calcular">

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $horas = $_POST["horas"];
    $minutos = $_POST["minutos"];

    $valor = 0;
    $taxa = 0;
    $diarias = 0;

    if ($horas <= 1) {
        $valor = 8;
    }

    elseif ($horas <= 3) {
        $valor = 8 + (($horas - 1) * 5);
    }

    elseif ($horas <= 8) {
        $valor = 18 + (($horas - 3) * 3.50);
    }

    elseif ($horas <= 12) {
        $valor = 18 + (($horas - 3) * 3.50);
        $taxa = 15;
    }

    else {
        $diarias = 1;
        $valor = 55;
    }

    $total = $valor + $taxa;

    echo "<h3>Resultado</h3>";

    echo "Tempo total: $horas horas e $minutos minutos<br>";
    echo "Valor das horas: R$ " . number_format($valor, 2, ',', '.') . "<br>";
    echo "Taxa adicional: R$ " . number_format($taxa, 2, ',', '.') . "<br>";
    echo "Quantidade de diárias: $diarias<br>";
    echo "<strong>Valor total: R$ " . number_format($total, 2, ',', '.') . "</strong>";

}

?>

</body>
</html>