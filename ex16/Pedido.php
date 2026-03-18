<?php

class Pedido {
    private $cliente;
    private $produtos = [];
    private $data;

    public function __construct($cliente, $data) {
        $this->cliente = $cliente;
        $this->data = $data;
    }

    public function getCliente() {
        return $this->cliente;
    }

    public function getData() {
        return $this->data;
    }

    public function getProdutos() {
        return $this->produtos;
    }

    public function setCliente($cliente) {
        $this->cliente = $cliente;
    }

    public function setData($data) {
        $this->data = $data;
    }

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

    public function resumo() {
        $saida = "<h2>Resumo do Pedido</h2>";
        $saida .= "Cliente: " . $this->cliente->getNome() . "<br>";
        $saida .= "Data: " . $this->data . "<br><br>";

        $saida .= "<strong>Produtos:</strong><br>";

        foreach ($this->produtos as $produto) {
            $saida .= "- " . $produto->getNome() . " (R$ " . $produto->getPreco() . ")<br>";
        }

        $saida .= "<br><strong>Total: R$ " . $this->calcularTotal() . "</strong>";

        return $saida;
    }
} 

?>