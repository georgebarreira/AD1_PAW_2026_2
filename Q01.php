<?php

$usuarios = [12,15,12,20,15,12];
$dias = [5,3,10,8,2,7];

function calcularTempoEmprestado($chave, $valor) {    
    $resultado = [];
    for ($i = 0; $i < count($chave); $i++) {
        if (isset($resultado[$chave[$i]])) {
            $resultado[$chave[$i]] += $valor[$i];
        } else{
            $resultado[$chave[$i]] = $valor[$i] ;

        }
    }
    return $resultado;
}

$imprimir = calcularTempoEmprestado($usuarios, $dias);
foreach ($imprimir as $usuario => $totalDias) {
    echo $usuario . " => " . $totalDias . "\n";
}
    /* 
        trabalhei com a idéia de um hash set chave valor só a sintaxe apresentou dificuldades
    */
?>