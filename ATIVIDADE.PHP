<?php

// Classe base
class Pessoa {
    protected $nome;
    protected $cpf;
    protected $idade;

    public function __construct($nome, $cpf, $idade) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->idade = $idade;
    }

    public function apresentar() {
        echo "Nome: {$this->nome}<br>";
        echo "CPF: {$this->cpf}<br>";
        echo "Idade: {$this->idade}<br>";
    }
}

// Classe Estudante
class Estudante extends Pessoa {
    private $curso;
    private $matricula;

    public function __construct($nome, $cpf, $idade, $curso, $matricula) {
        parent::__construct($nome, $cpf, $idade);
        $this->curso = $curso;
        $this->matricula = $matricula;
    }

    public function apresentar() {
        parent::apresentar();
        echo "Curso: {$this->curso}<br>";
        echo "Matrícula: {$this->matricula}<br>";
        echo "Tipo: Estudante<br><br>";
    }
}

// Classe Professor
class Professor extends Pessoa {
    private $funcao;
    private $salario;

    public function __construct($nome, $cpf, $idade, $funcao, $salario) {
        parent::__construct($nome, $cpf, $idade);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }

    public function apresentar() {
        parent::apresentar();
        echo "Função: {$this->funcao}<br>";
        echo "Salário: R$ {$this->salario}<br>";
        echo "Tipo: Professor<br><br>";
    }
}

// Classe Servidor
class Servidor extends Pessoa {
    private $funcao;
    private $salario;

    public function __construct($nome, $cpf, $idade, $funcao, $salario) {
        parent::__construct($nome, $cpf, $idade);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }

    public function apresentar() {
        parent::apresentar();
        echo "Função: {$this->funcao}<br>";
        echo "Salário: R$ {$this->salario}<br>";
        echo "Tipo: Servidor<br><br>";
    }
}

// Classe Visitante
class Visitante extends Pessoa {

    public function __construct($nome, $cpf, $idade) {
        parent::__construct($nome, $cpf, $idade);
    }

    public function apresentar() {
        parent::apresentar();
        echo "Tipo: Visitante<br><br>";
    }
}

// Cadastro de pessoas

$aluno = new Estudante(
    "Carlos",
    "111.111.111-11",
    20,
    "Sistemas para Internet",
    "2023001"
);

$professor = new Professor(
    "Ana",
    "222.222.222-22",
    40,
    "Professora de Programação",
    5500
);

$servidor = new Servidor(
    "Marcos",
    "333.333.333-33",
    35,
    "Técnico Administrativo",
    3200
);

$visitante = new Visitante(
    "João",
    "444.444.444-44",
    28
);

// Exibição dos dados

$aluno->apresentar();
$professor->apresentar();
$servidor->apresentar();
$visitante->apresentar();

?>