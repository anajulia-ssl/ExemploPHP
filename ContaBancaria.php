<?php

abstract class ContaBancaria implements OperacoesBancarias
{
    // atributos privados → encapsulamento
    private string $numeroConta;
    private string $titular;
    private float $saldo;

    // construtor → inicializa os atributos
    public function __construct(string $numeroConta, string $titular, float $saldoInicial = 0.0) {
        $this->numeroConta = $numeroConta;
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    // GETTERS protegidos para subclasses acessarem os atributos
    protected function getNumeroConta(): string {
        return $this->numeroConta;
    }

    protected function getTitular(): string {
        return $this->titular;
    }

    protected function getSaldo(): float {
        return $this->saldo;
    }

    // SETTER protegido para atualizar saldo
    protected function setSaldo(float $saldo) {
        $this->saldo = $saldo;
    }

    public function depositar(float $valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depósito de R$ $valor realizado na conta {$this->numeroConta}\n";
        } else {
            echo "Valor inválido para depósito.\n";
        }
    }

    public function sacar(float $valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
            echo "Saque de R$ $valor realizado na conta {$this->numeroConta}\n";
        } else {
            echo "Saldo insuficiente na conta {$this->numeroConta}\n";
        }
    }

    public function transferir(ContaBancaria $destino, float $valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
            $destino->depositar($valor);
            echo "Transferência de R$ $valor da conta {$this->numeroConta} para a conta {$destino->getNumeroConta()} realizada com sucesso.\n";
        } else {
            echo "Saldo insuficiente para transferência na conta {$this->numeroConta}\n";
        }
    }

    // método abstrato → cada tipo de conta deve implementar
    abstract public function exibirTipoConta();
}