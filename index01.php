<?php
define("NOME_DA_LOJA", "BriqueFácil");

$produto1 = "CocaCola";
$valor1 = "10";
$quantidade_comprada = "2";

$total = $valor1 * $quantidade_comprada;

echo "====". NOME_DA_LOJA ."====<br>";
echo "Produto: $produto1"."<br>";
echo "Total da compra: R$ $total";

?>