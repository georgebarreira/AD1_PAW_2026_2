<?php
    function validaTamanho($codigo){
        return strlen($codigo) === 11;
    }

    function primeiroNomeValido($codigo, $primeiroNome){
        $duasLetras = strtoupper(substr($primeiroNome, 0, 2));
        return ctype_upper(substr($codigo, 0, 2)) && substr($codigo, 0, 2) === $duasLetras;
    }

    function validaDigitos($codigo){
        $digitos = substr($codigo, 2, 5);
        return ctype_digit($digitos);
    }
    
    function validaTraco($codigo){
        return isset($codigo[7]) && $codigo[7] === "-";
    }

    function validaFimSobrenome($codigo, $ultimoSobrenome) {
        $ultimasLetras = strtolower(substr($ultimoSobrenome, -3));
        return ctype_lower(substr($codigo, 8, 3)) && substr($codigo, 8, 3) === $ultimasLetras;
    }

    function validaSoma($codigo){
        $digitos = substr($codigo, 2, 5);
        if (!ctype_digit($digitos)) return false;
        
        $soma = 0;
        for ($i = 0; $i < strlen($digitos); $i++) {
            $soma += (int)$digitos[$i];
        }
        return ($soma % 2 === 0);
    }

    function codigoPatrimonioValido($codigo, $nomeCompleto){
       
        $partes = explode(" ", trim($nomeCompleto));
        $primeiroNome = $partes[0];
        $ultimoNome = $partes[count($partes) - 1];

        $listaErros = [];

        
        if (!validaTamanho($codigo)){
            $listaErros[] = "Tamanho do patrimônio inválido (deve ter 11 caracteres).";
        } 
        if (!primeiroNomeValido($codigo, $primeiroNome)){
            $listaErros[] = "Iniciais do código não correspondem ao primeiro nome em maiúsculas.";
        }
        if (!validaDigitos($codigo)){
            $listaErros[] = "Os caracteres da posição 3 à 7 devem ser 5 dígitos numéricos.";
        }
        if (!validaTraco($codigo)){
            $listaErros[] = "Não há hífen na 8ª posição.";
        }
        if (!validaFimSobrenome($codigo, $ultimoNome)){
            $listaErros[] = "Os 3 últimos caracteres não correspondem ao fim do sobrenome em minúsculas.";
        }
        if (!validaSoma($codigo)){
            $listaErros[] = "A soma dos 5 dígitos não é um número par.";
        }

        
        if (!empty($listaErros)) {
            echo "Código Inválido. Erros encontrados:\n";
            foreach ($listaErros as $index => $txtErro) {
                echo ($index + 1) . " => " . $txtErro . "\n";
            }
            return false;
        }

        return true;
    }  

    // Exemplo de Teste
    $code = "CE173465-erj";
    $nome = "Caelta Cecierj";

    if (codigoPatrimonioValido($code, $nome)) {
        echo "Código Válido!";
    }
    /* 
    Principal dificuldade foi entender como explode funciona.
*/

?>