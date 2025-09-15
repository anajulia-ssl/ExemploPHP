# Conceitos Básicos de PHP

Este arquivo explica os principais elementos do PHP usados em exercícios de POO e scripts simples.

## 1️⃣ O que é `<?php`

É a tag de abertura do PHP. Todo código PHP deve começar com `<?php` para que o interpretador do PHP saiba que o que vem depois é código PHP.  
No final do arquivo, você pode colocar `?>` mas não é obrigatório se o arquivo só tiver PHP.

## 2️⃣ Comentários

PHP aceita 3 tipos de comentários:

```php
// Comentário de linha
# Também comentário de linha

/*
Comentário de bloco ou múltiplas linhas
Pode escrever várias linhas aqui
*/
```

## 3️⃣ Variáveis

Todas as variáveis em PHP começam com `$`. Não precisa declarar o tipo (PHP é dinamicamente tipado).

```php
$nome = "Ana";       // string
$idade = 25;         // inteiro
$salario = 1500.50;  // float (decimal)
$ativo = true;       // booleano (true/false)
```

## 4️⃣ Echo

`echo` é usado para exibir algo na tela. Pode exibir texto, números ou variáveis.

```php
echo "Olá, mundo!\n";             // exibe texto
echo "Nome: $nome\n";             // pode exibir variável diretamente
echo "Idade: " . $idade . "\n";   // ou concatenar com ponto (.)
```

## 5️⃣ Operadores básicos

```php
$soma = 10 + 5;        // adição
$subtracao = 10 - 5;   // subtração
$multiplicacao = 10 * 5; // multiplicação
$divisao = 10 / 5;     // divisão
$modulo = 10 % 3;      // resto da divisão
```

## 6️⃣ Condicional if/else

```php
if ($idade >= 18) {
    echo "Maior de idade\n";
} else {
    echo "Menor de idade\n";
}
```

## 7️⃣ Laços de repetição

**While**

```php
$contador = 1;
while ($contador <= 3) {
    echo "Contador: $contador\n";
    $contador++;
}
```

**For**

```php
for ($i = 1; $i <= 3; $i++) {
    echo "For: $i\n";
}
```

**Foreach (para arrays)**

```php
$frutas = ["maçã", "banana", "laranja"];
foreach ($frutas as $fruta) {
    echo "Fruta: $fruta\n";
}
```

## 8️⃣ Funções

Funções agrupam código que pode ser reutilizado.

```php
function soma($a, $b) {
    return $a + $b;
}

$resultado = soma(5, 3);
echo "Resultado da soma: $resultado\n";
```

## 9️⃣ Classes e Objetos

PHP também suporta POO, parecido com Java.

```php
class Pessoa {
    private $nome;
    private $idade;

    // construtor → inicializa a pessoa
    public function __construct($nome, $idade) {
        $this->nome = $nome;  // $this refere-se ao objeto atual
        $this->idade = $idade;
    }

    // método → ação da pessoa
    public function apresentar() {
        echo "Olá, meu nome é {$this->nome} e tenho {$this->idade} anos.\n";
    }
}

// criar objeto da classe Pessoa
$pessoa1 = new Pessoa("Ana", 25);
$pessoa1->apresentar();
```

## 1️⃣0️⃣ Classes abstratas e interfaces

**Classe abstrata**

```php
abstract class Animal {
    abstract public function emitirSom(); // método abstrato, precisa ser implementado
}

class Cachorro extends Animal {
    public function emitirSom() {
        echo "Au Au!\n";
    }
}

$cachorro = new Cachorro();
$cachorro->emitirSom();
```

**Interface**

```php
interface Controlavel {
    public function ligar();
    public function desligar();
}

class Radio implements Controlavel {
    public function ligar() {
        echo "Radio ligado\n";
    }
    public function desligar() {
        echo "Radio desligado\n";
    }
}

$radio = new Radio();
$radio->ligar();
$radio->desligar();
```

## 1️⃣1️⃣ Observações finais

- PHP é uma linguagem interpretada → não precisa compilar como Java
- `$this` refere-se ao próprio objeto (igual ao `this` do Java)
- `public/protected/private` → controle de acesso (encapsulamento)
- Concatenação de strings em PHP é com ponto (`.`)

## Comparação PHP x Java

| Conceito PHP               | Equivalente Java           | Explicação rápida          |
| -------------------------- | ------------------------- | ------------------------- |
| `<?php`                    | `public static void main` | Começo do código PHP      |
| `$variavel`                | `tipo variavel`           | Variável (começa com `$`) |
| `echo`                     | `System.out.println()`    | Exibe algo na tela        |
| `.`                        | `+`                       | Concatenação de strings   |
| `//` ou `/* */`            | `//` ou `/* */`           | Comentários               |
| `function nome()`          | `tipo nome()`             | Declara função/método     |
| `class Nome {}`            | `class Nome {}`           | Declara classe            |
| `extends`                  | `extends`                 | Herança de classe         |
| `implements`               | `implements`              | Implementa interface      |
| `abstract class`           | `abstract class`          | Classe abstrata           |
| `interface`                | `interface`               | Interface                 |
| `$this->atributo`          | `this.atributo`           | Referência ao objeto atual|
| `private/protected/public` | `private/protected/public`| Controle de acesso        |

