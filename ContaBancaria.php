<?php
class Conta
{

   /*private: serve para não mudar os dados que estão armazenados nele 
    por exenplo na variavel $saldo se alguem tiver um saldo de 100 reais 
    não podera ser alterado porque os dados ali estão privados e não podem 
    ser alterados
     */
   private $titular;
   private $numeroConta;
   private $saldo;

   /*__construct: É uma função no qual você inicializar os atributos do objeto ou seja 
    eu posso dar um nome ao titular do objeto em precisar declarar um por um 
     */
   public function __construct($titular, $numeroConta, $saldo)
   {
      $this->titular = $titular;
      $this->numeroConta = $numeroConta;
      $this->saldo = $saldo;
   }

   /*getters: Ele é utilizado para exibir no progrma, ele é mais utilizado para
      proteger os dados internos da classe e consistencia 
      */
   public function getTitular()
   {
      return $this->titular;
   }
   public function getNumeroConta()
   {
      return $this->numeroConta;
   }
   public function getSaldoFormatado()
   {
      return $this->saldo;
   }
   /*setters: Ele é utilizado para trocar o valor da variavel privada para ser mais seguro
    e mais facil de alterar os dados
      */
   public function setDepositar($valor)
   {
      if ($valor > 0) {
         $this->saldo += $valor;
      }
   }
   public function setSacar($valor)
   {
      if ($valor > 0 && $valor <= $this->saldo) {
         $this->saldo -= $valor;
      }
   }
  
}