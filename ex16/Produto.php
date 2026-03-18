<?php

class Produto {
    private $nome;
    private $preco;
    private $descricao;

    public function __construct($nome, $preco, $descricao) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->descricao = $descricao;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function setPreco($preco) {
        if ($preco < 0) {
            return "Preço inválido!";
        }
        $this->preco = $preco;
        return null;
    }

    public function setDescricao($descricao) {
        $this->descricao = $descricao;
    }
} ?>
