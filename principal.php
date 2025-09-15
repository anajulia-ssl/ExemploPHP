<?php


// criando contas
$cc1 = new ContaCorrente("001", "Ana");
$cc2 = new ContaCorrente("002", "Carlos");
$cp1 = new ContaPoupanca("101", "Maria");
$cp2 = new ContaPoupanca("102", "João");

// realizando operações
echo "\n=== Operações Conta Corrente 001 ===\n";
$cc1->depositar(500);
$cc1->sacar(1800); // dentro do limite
$cc1->transferir($cp1, 200);

echo "\n=== Operações Conta Poupança 101 ===\n";
$cp1->calcularRendimento();

echo "\n=== Operações Conta Poupança 102 ===\n";
$cp2->depositar(300);
$cp2->sacar(50);
$cp2->transferir($cc2, 100);

// lista polimórfica → podemos chamar os métodos comuns de todas as contas
$contas = [$cc1, $cc2, $cp1, $cp2];

echo "\n=== Saldo e Tipo de Conta ===\n";
foreach ($contas as $conta) {
    $conta->exibirTipoConta();
    echo "Saldo atual: R$ " . $conta->getSaldo(); // 2 casas decimais
}
