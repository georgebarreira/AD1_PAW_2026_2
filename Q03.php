<?php

class Usuario {
    private $nome;
    private $matricula;
    private $limiteEmprestimos;

    public function __construct($nome, $matricula, $limiteEmprestimos) {
        $this->nome = $nome;
        $this->matricula = $matricula;
        $this->limiteEmprestimos = $limiteEmprestimos;
    }

    public function getMatricula() {
        return $this->matricula;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getLimiteEmprestimos() {
        return $this->limiteEmprestimos;
    }

    public function exibirDados() {
        echo "Usuário: {$this->nome} | Matrícula: {$this->matricula} | Limite Restante: {$this->limiteEmprestimos}\n";
    }

    public function permitirEmprestimo() {
        return $this->limiteEmprestimos > 0;
    }

    public function reduzirLimite() {
        if ($this->limiteEmprestimos > 0) {
            $this->limiteEmprestimos--;
            return true;
        }
        return false;
    }

    public function devolverItem() {
        $this->limiteEmprestimos++;
    }
}


class Equipamento {
    private $codigo;
    private $descricao;
    private $quantidade;

    public function __construct($codigo, $descricao, $quantidade) {
        $this->codigo = $codigo;
        $this->descricao = $descricao;
        $this->quantidade = $quantidade;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function estarDisponivel($qtd) {
        return $this->quantidade >= $qtd;
    }

    public function retirar($qtd) {
        if ($this->estarDisponivel($qtd)) {
            $this->quantidade -= $qtd;
            return true;
        }
        return false;
    }

    public function adicionar($qtd) {
        $this->quantidade += $qtd;
    }

    public function exibirInformacoes() {
        echo "Código: {$this->codigo} | Descrição: {$this->descricao} | Em Estoque: {$this->quantidade}\n";
    }
}


class Laboratorio {
    private $usuarios = [];
    private $equipamentos = [];
    private $emprestimos = [];

    public function adicionarUsuario($usuario) {
        $this->usuarios[] = $usuario;
    }

    public function adicionarEquipamento($equipamento) {
        $this->equipamentos[] = $equipamento;
    }

    
    private function buscarUsuario($matricula) {
        for ($i = 0; $i < count($this->usuarios); $i++) {
            if ($this->usuarios[$i]->getMatricula() === $matricula) {
                return $this->usuarios[$i];
            }
        }
        return null;
    }

    
    private function buscarEquipamento($codigo) {
        for ($i = 0; $i < count($this->equipamentos); $i++) {
            if ($this->equipamentos[$i]->getCodigo() === $codigo) {
                return $this->equipamentos[$i];
            }
        }
        return null;
    }

    public function realizarEmprestimo($matricula, $codigo, $quantidade) {
        echo ">>> Tentativa de Empréstimo: Matrícula {$matricula} | Equipamento {$codigo} | Qtd: {$quantidade}\n";

        
        $usuario = $this->buscarUsuario($matricula);
        if ($usuario === null) {
            echo "ERRO: Usuário de matrícula '{$matricula}' não foi encontrado.\n\n";
            return false;
        }

        
        $equipamento = $this->buscarEquipamento($codigo);
        if ($equipamento === null) {
            echo "ERRO: Equipamento de código '{$codigo}' não foi encontrado.\n\n";
            return false;
        }

        
        if (!$equipamento->estarDisponivel($quantidade)) {
            echo "ERRO: Estoque insuficiente para '{$equipamento->getDescricao()}'. Disponível: {$equipamento->getQuantidade()}, Solicitado: {$quantidade}.\n\n";
            return false;
        }

        
        if (!$usuario->permitirEmprestimo()) {
            echo "ERRO: O usuário '{$usuario->getNome()}' excedeu o limite de empréstimos simultâneos.\n\n";
            return false;
        }

        
        $equipamento->retirar($quantidade);
        $usuario->reduzirLimite();

        $this->emprestimos[] = [
            'matricula' => $matricula,
            'codigo' => $codigo,
            'quantidade' => $quantidade
        ];

        echo "Empréstimo realizado com sucesso!\n\n";
        return true;
    }

    public function listarEmprestimosUsuario($matricula) {
        echo "=== Empréstimos do Usuário (Matrícula: {$matricula}) ===\n";
        $encontrou = false;
        for ($i = 0; $i < count($this->emprestimos); $i++) {
            if ($this->emprestimos[$i]['matricula'] === $matricula) {
                echo "- Equipamento Código: {$this->emprestimos[$i]['codigo']} | Quantidade: {$this->emprestimos[$i]['quantidade']}\n";
                $encontrou = true;
            }
        }
        if (!$encontrou) {
            echo "Nenhum empréstimo registrado para esta matrícula.\n";
        }
        echo "\n";
    }

    public function listarEquipamentosDisponiveis() {
        echo "=== Equipamentos Disponíveis no Laboratório ===\n";
        for ($i = 0; $i < count($this->equipamentos); $i++) {
            if ($this->equipamentos[$i]->getQuantidade() > 0) {
                $this->equipamentos[$i]->exibirInformacoes();
            }
        }
        echo "\n";
    }
}


$lab = new Laboratorio();

// add 3 usuários
$u1 = new Usuario("George Barreira", "202601", 2);
$u2 = new Usuario("Maria Silva", "202602", 1);
$u3 = new Usuario("João Souza", "202603", 3);

$lab->adicionarUsuario($u1);
$lab->adicionarUsuario($u2);
$lab->adicionarUsuario($u3);

// cria 4 equipamentos
$e1 = new Equipamento("EQ001", "Notebook Dell", 5);
$e2 = new Equipamento("EQ002", "Mouse Óptico", 10);
$e3 = new Equipamento("EQ003", "Teclado USB", 2);
$e4 = new Equipamento("EQ004", "Projetor HDMI", 1);

// add 4 equipamentos
$lab->adicionarEquipamento($e1);
$lab->adicionarEquipamento($e2);
$lab->adicionarEquipamento($e3);
$lab->adicionarEquipamento($e4);



# realiza emprestimos
$lab->realizarEmprestimo("202601", "EQ001", 1); 
$lab->realizarEmprestimo("202601", "EQ002", 2);
$lab->realizarEmprestimo("202602", "EQ003", 1); 
$lab->realizarEmprestimo("202603", "EQ004", 1); 
$lab->realizarEmprestimo("202603", "EQ002", 1); 
$lab->realizarEmprestimo("202601", "EQ999", 1); 
$lab->realizarEmprestimo("202602", "EQ001", 1); 


$lab->listarEmprestimosUsuario("202601");
$lab->listarEquipamentosDisponiveis();

?>