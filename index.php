<?php
 require_once 'contaBancaria.php'
/*aqui colocamos o que ia estar nas variaveis privados da classe conta  */
$pessoa1 = new Conta("João", "12345-6", 1000);
$pessoa2 = new Conta("Maria", "98765-4", 500);

/*Aqui usamos o metodo getter para mostrar na tela o que aparece dentro das variaveis */
echo "Titular: " . $pessoa1->getTitular() . "<br>";
echo "Número da Conta: " . $pessoa1->getNumeroConta() . "<br>";
echo "Saldo: R$ " . $pessoa1->getSaldoFormatado() . "<br><br>";

/*Aqui usamos o metodo setter para mudar o valor da variavel privada */
$pessoa1->setDepositar(200);

echo "Após depositar R$ 200,00<br>";
echo "Novo Saldo: R$ " . $pessoa1->getSaldoFormatado() . "<br><br>";

$pessoa1->setSacar(150);

echo "Após sacar R$ 150,00<br>";
echo "Novo Saldo: R$ " . $pessoa1->getSaldoFormatado() . "<br><br>";


echo "Titular: " . $pessoa2->getTitular() . "<br>";
echo "Número da Conta: " . $pessoa2->getNumeroConta() . "<br>";
echo "Saldo: R$ " . $pessoa2->getSaldoFormatado() . "<br><br>";

$pessoa2->setDepositar(300);

echo "Após depositar R$ 300,00<br>";
echo "Novo Saldo: R$ " . $pessoa2->getSaldoFormatado() . "<br><br>";

$pessoa2->setSacar(100);

echo "Após sacar R$ 100,00<br>";
echo "Novo Saldo: R$ " . $pessoa2->getSaldoFormatado() . "<br><br>";

?>