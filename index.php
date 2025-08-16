<?php

?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Avaliação Diagnóstica</title>
</head>
<body>
<?php
// Questão 1
$temperatura1 = 32;
$temperatura2 = 28;
$temperatura3 = 14;
$temperatura4 = 22;
$temperatura5 = 35;

// Array para armazenar as temperaturas
$temperaturas = [$temperatura1, $temperatura2, $temperatura3, $temperatura4, $temperatura5];
$somaTemperaturas = 0;

// Exibindo as temperaturas e verificando as condições
foreach ($temperaturas as $temperatura) {
    echo "Temperatura: $temperatura °C\n";
    if ($temperatura > 30) {
        echo "Alerta: temperatura alta!\n";
    } elseif ($temperatura < 15) {
        echo "Alerta: temperatura baixa!\n";
    } else {
        echo "Temperatura normal.\n";
    }
    $somaTemperaturas += $temperatura;
}

// Calculando a média
$mediaTemperaturas = $somaTemperaturas / count($temperaturas);
echo "Média das temperaturas: $mediaTemperaturas °C\n";
?>

</body>
</html>
 

Questão 2
?><!DOCTYPE html> 
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Avaliação Diagnóstica</title>
</head>
<body>

<?php //Questão 2 
$numero = 5; // Defina um número entre 1 e 10

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    $parOuImpar = ($resultado % 2 == 0) ? 'par' : 'ímpar';
    echo "$numero x $i = $resultado ($parOuImpar)<br>";
}
?>



</body>
</html>
 
Questão 3 

?><!DOCTYPE html> 
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Avaliação Diagnóstica</title>
</head>
<body>
<?php
// Definindo os preços dos produtos
$produto1 = 50.00;
$produto2 = 30.00;
$produto3 = 40.00;
$produto4 = 60.00;
$produto5 = 25.00;

// Calculando o total da compra
$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

// Verificando se o total é maior que 200
if ($total > 200) {
    $desconto = $total * 0.10; // 10% de desconto
    $totalComDesconto = $total - $desconto;
    echo "Total da compra: R$ " . number_format($total, 2,) . "\n";
    echo "Desconto aplicado: R$ " . number_format($desconto, 2,) . "\n";
    echo "Total com desconto: R$ " . number_format($totalComDesconto, 2, ) . "\n";
} else {
    echo "Total da compra: R$ " . number_format($total, 2, ',', '.') . "\n";
}
?>

</body>
</html>

Questão 4
?><!DOCTYPE html> 
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Avaliação Diagnóstica</title>
</head>
<body>
<?php
$idades = [10, 15, 25, 60, 5];
$categorias = [
    "Criança" => 0,
    "Adolescente" => 0,
    "Adulto" => 0,
    "Idoso" => 0
];

foreach ($idades as $idade) {
    if ($idade < 13) {
        $categorias["Criança"]++;
    } elseif ($idade >= 13 && $idade <= 19) {
        $categorias["Adolescente"]++;
    } elseif ($idade >= 20 && $idade < 60) {
        $categorias["Adulto"]++;
    } else {
        $categorias["Idoso"]++;
    }
}

foreach ($categorias as $categoria => $quantidade) {
    echo "$categoria: $quantidade\n";
}
?>
</body>
</html>
