<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valorHora = floatval($_POST["valorHora"]);
    $horasMes = floatval($_POST["horasMes"]);
    $salarioBruto = $valorHora * $horasMes;
 
    if ($salarioBruto > 2000) {
        $imposto = $salarioBruto * 0.05;
    } else {
        $imposto = 0;
    }
    $salario = $salarioBruto - $imposto;
 
    echo "<p>Salário bruto: R$ " . $salarioBruto . "</p>";
    echo "<p>Imposto: R$ " . $imposto . "</p>";
    echo "<p>Salário líquido: R$ " . $salario . "</p>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
    <title>Cálculo de Salário</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
   