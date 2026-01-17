<?php 
  class Conta{
    private $numConta;
    private $tipo;
    private $nome;
    private $saldo;
    private $status;
    
    function __construct(){
      $this->status = false; 
      $this->saldo = 0.00;   
    }

    public function __get($att){
      return $this->$att;
    }

    public function __set($att, $valor){
      $this->$att = $valor;
    }

    function abrirConta($tipo, $nome){
      $this->tipo = $tipo;
      if($tipo === "cc")
        $this->saldo = 50.00;
      else if($tipo === "cp")
        $this->saldo = 150.00;
      else{
        echo 'Tipo de conta invalida';
        return 0;
      }
      $this->nome = $nome;
      $this->status = true;
      $this->numConta = rand(1000, 2000);
    }

    function fecharConta(){
      if($this->saldo === 0.00){
        $this->status = false;
        echo 'Conta fechada';
      }else{
        echo'Conta não pode ser fechada';
        return 0;
      }
    }

    function depositar($valor){
      if($this->status)
        $this->saldo += $valor;
      else {
        echo 'Conta não está aberta';
        return 0;
      }
    }

    function sacar($valor){
      if($this->saldo >= $valor && $this->status)
        $this->saldo -= $valor;
      else{
        echo 'Saldo insuficiente';
        return 0;
      }
    }

    function pagarMensal(){
       
    }
  }

  $conta = new Conta();
  $conta->abrirConta("cp", "Débora");
  $conta->depositar(50.00);
  $conta->sacar(150.00);
  $conta->sacar(50.00);
  $conta->fecharConta();
  echo '<pre>';
  print_r($conta);
  echo '<pre/>';
  unset($conta); 
?>