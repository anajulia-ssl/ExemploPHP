<?php

class ContaPoupanca extends ContaBancaria
{
    // método específico da poupança → calcula rendimento de 2%
    public function calcularRendimento() {
        $rendimento = $this->getSaldo() * 0.02; // 2%
        $this->setSaldo($this->getSaldo() + $rendimento);
        echo "Rendimento de R$ $rendimento aplicado na Conta Poupança {$this->getNumeroConta()}\n";
    }

    // sobrescrevendo método abstrato
    public function exibirTipoConta() {
        echo "Conta Poupança - Titular: {$this->getTitular()}, Número: {$this->getNumeroConta()}\n";
    }
}