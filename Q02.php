<?php
    function validaTamanho($tamanho){
        if (strlen($tamanho)== 11) return true;
        else return false;
    }

    function codigoPatrimonioValido($codigo){
        ainda em execução aqui
    }
$teste1  = validaTamanho("asdfghjjgds");
if ($teste1) {
    echo "teste1 ok"."\n";
}else {
    echo "teste1 falso"."\n";
}
$teste2  = validaTamanho("asdfghjjgd");
if ($teste2) {
    echo "teste2 ok"."\n";
}else {
    echo "teste2 falso"."\n";
}
$teste3  = validaTamanho("asdfghjjgdsf");
if ($teste3) {
    echo "teste3 ok"."\n";
}else {
    echo "teste3 falso"."\n";
}



?>