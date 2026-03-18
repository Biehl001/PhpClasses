<?php

class ContaBancaria {
    private $titular;
    private $saldo;

    public function __construct($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function getTitular() {
        return $this->titular;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function depositar($valor) {
        if ($valor <= 0) {
            return "Erro: valor inválido para depósito!";
        }

        $this->saldo += $valor;
        return null;
    }

    public function sacar($valor) {
        if ($valor <= 0) {
            return "Erro: valor inválido para saque!";
        }

        if ($valor > $this->saldo) {
            return "Erro: saldo insuficiente!";
        }

        $this->saldo -= $valor;
        return null;
    }
} 

    ?>