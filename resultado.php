<?php

$dia = $_REQUEST['campo_dia'];
$mes = $_REQUEST['campo_mes'];
$ano = $_REQUEST['campo_ano'];

$anjo = 0;
$safadeza = 0;

function somatorio(int $n){
    $soma = 0;

    for ($i=1; $i <= $n; $i++) { 
        $soma += $i;
    }

    return $soma;
}

function somaDigitos(int $numero)
{
    $soma = 0;

    while ($numero > 0) {
        $digito = $numero % 10; // pega o último dígito
        $soma += $digito;       // soma o dígito
        $numero = $numero / 10; // remove o último dígito
    }

    return $soma;
}

function safadometro(int $dia, int $mes, int $ano){
    global $anjo;
    global $safadeza;

    $safadeza = somatorio($mes) + (somaDigitos($ano) * (50 - $dia)) / 10;
    $anjo = 100 - $safadeza;
}

safadometro($dia, $mes, $ano);

    print("Não anjo: $safadeza%<br>");
    print("Anjo: $anjo%");