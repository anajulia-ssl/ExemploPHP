<?php

// Interface define os métodos obrigatórios que todas as contas devem ter
interface OperacoesBancarias
{
    public function depositar(float $valor); // método para depositar
    public function sacar(float $valor); // método para sacar
    public function transferir(ContaBancaria $destino, float $valor); // método para transferir para outra conta

}