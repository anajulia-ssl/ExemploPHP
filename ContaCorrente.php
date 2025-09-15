<?php

class ContaCorrente extends ContaBancaria
{
    private float $limiteSaque = 500.0;

    // sobrescrevendo método sacar() para considerar limite
    public function sacar(float $valor) {
        if ($valor <= $this->getSaldo() + $this->limiteSaque) {
            $this->setSaldo($this->getSaldo() - $valor);
            echo "Saque de R$ $valor realizado na Conta Corrente {$this->getNumeroConta()}\n";
        } else {
            echo "Saque excede o limite da Conta Corrente {$this->getNumeroConta()}\n";
        }
    }

    // sobrescrevendo método abstrato
    public function exibirTipoConta() {
        echo "Conta Corrente - Titular: {$this->getTitular()}, Número: {$this->getNumeroConta()}\n";
    }
}