<?php

class Carrinho {
    private $produtos = [];

    public function adicionarProduto($produto) {
        $this->produtos[] = $produto;
    }

    public function calcularTotal() {
        $total = 0;

        foreach ($this->produtos as $produto) {
            $total += $produto->getPreco();
        }

        return $total;
    }

    public function listarProdutos() {
        $lista = "";

        foreach ($this->produtos as $produto) {
            $lista .= $produto->getNome() . " - R$ " . $produto->getPreco() . "<br>";
        }

        return $lista;
    }
}