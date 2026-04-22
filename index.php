<?php
echo "pagina principal";
$nome = "asafe santos";
$idade = 17 ;
$comida = "salgado";
$objeto = "caderno";
echo "<br>";
echo "olá meu nome é $nome";
echo "<br>";
echo "tenho $idade de idade";
echo "<br>";
echo "minha comida favorita é $comida";
echo "<br>";
echo "meu objeto de estudo é $objeto";
echo "<br>";
function soma($n1,$n2){
    $resultado = $n1 + $n2;
    return "a soma de $n1 e $n2 é $resultado";
}
echo soma (10,25);
echo "<br>";
function subtracão ($n1,$n2){
    $resultado = $n1 - $n2;
    return "a diferençia de $n1 e $n2 é $resultado";
}
echo subtracão (100,50);
echo "<br>";
function multiplicão ($n1,$n2){
    $resultado = $n1 * $n2;
    return "o produto de $n1 e $n2 é $resultado";
}
echo multiplicão (5,5);
echo "<br>";
function divisão ($n1,$n2){
    $resultado = $n1 / $n2;
    return "o quociente de $n1 e $n2 é $resultado";
}
echo divisão (10,5);

