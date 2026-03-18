<?php

class Pessoa {
    public $nome;

    public function apresentar() {
        echo "Olá, meu nome é " . $this->nome;
    }
}

// Criando objeto
$pessoa = new Pessoa();
$pessoa->nome = "Arthur";

// Testando
$pessoa->apresentar();

?>