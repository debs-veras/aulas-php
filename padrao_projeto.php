<?php 

  //Padrão de Projeto: Factory Method
  class Teste1{
    private function __construct(){}
    public static function criaClass(){
      return new Teste1();
    }
    public function cheguei(){
      echo 'cheguei aqui';
    }
  }

  $objeto = Teste1::criaClass();
  $objeto->cheguei();
  
  //Padrão de Projeto: Singleton
  class Teste2{
    private static Teste2 $instancia;
    private $atributo;
    private function __construct(){}
    public static function criaClass(){
      if(!isset(self::$instancia))
        self::$instancia = new Teste2();
      return self::$instancia;
    }
    public function setAtributo($valor){
      $this->atributo = $valor;
    }
    public function getAtributo(){
      return $this->atributo;
    }
    public function cheguei(){
      echo 'cheguei aqui';
    }
  }

  $objeto = Teste2::criaClass();
  $objeto->setAtributo('123');
  echo $objeto->getAtributo().'<br/>';
  $objeto2 = Teste2::criaClass();
  echo $objeto2->getAtributo().'<br/>';
  $objeto2->setAtributo('12345');
  echo $objeto->getAtributo().'<br/>';
?>