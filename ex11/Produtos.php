<?php

class Produto {
    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function aplicarDesconto($percentual) {
        $desconto = ($this->preco * $percentual) / 100;
        $this->preco -= $desconto;
    }
}

?>