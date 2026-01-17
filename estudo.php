<?php 
/*  class Caneta{
    var $modelo;
    var $cor;
    var $tampada;
    var $carga;

    function rabiscar(){
      if(!$this->tampada)
        echo'Caneta está rabiscando<br/>';
      else 
        echo'error<br/>';
    }

    function tampar(){
      $this->tampada = true;
    }

    function destampar(){
        $this->tampada = false;
    }
  }

  $c1 = new Caneta();
  $c1->cor = 'Azul';
  $c1->ponta = 0.5;
  $c1->tampada = false;
  echo'<pre>';
  print_r($c1);
  echo'</pre>';
  $c1->rabiscar();
  $c1->tampar();
  $c1->rabiscar();


	interface Controlador{
		public  function desligar();
	}

   abstract class Teste{
     private $teste;

     function ligar(){
       $this->ligando = true;
       echo 'Controle ligado';
     }
   }

  class Controle extends Teste implements Controlador{
    public $volume;
    public $ligando;

    function __construct(){
      $this->volume = 50;
      $this->ligando = false; 
    }

   public function desligar(){
      $this->ligando = false;
      echo 'Controle desligado';
    }
  }

  $controle = new Controle();

  $controle->ligar();

  class Lutador{
    private $nome;
    private $nacionalidade;
    private $idade;
    private $altura;
    private $peso;
    private $categoria;
    private $vitorias;
    private $derrotas;
    private $empates;
  
    function __set($att, $valor){
      $this->$att = $valor;
    }

    function __get($att){
      return $this->$att;
    }
    
    private function defineCategoria($peso){
      if($peso < 52.2)
        return 'Inválido';
      else if($peso <= 70.3)
        return'Leve';
      else if($peso <= 83.9)
        return'Médio';
      else if($peso <= 120.2)
        return'pesado';
      else
        return'Inválido';
    }

    function __construct($nome, $nacionalidade, $idade, $peso, $altura, $vitorias, $derrotas, $empates){
      $this->__set('nome', $nome);
      $this->__set('nacionalidade', $nacionalidade);
      $this->__set('idade', $idade);
      $this->__set('peso', $peso);
      $this->__set('altura', $altura);
      $this->__set('categoria', $this->defineCategoria($peso));
      $this->__set('vitorias', $vitorias);
      $this->__set('derrotas', $derrotas);
      $this->__set('empates', $empates);
    }
    
    function ganharLuta(){
      $this->__set('vitorias', $this->__get('vitorias') + 1);
    }

    function perderLuta(){
      $this->__set('derrotas', $this->__get('derrotas') + 1);
    }

    function empatarLuta(){
      $this->__set('empates', $this->__get('empates') + 1);
    }
    
    function apresentar($lutador){
      echo'<pre>';
      print_r($lutador);
      echo'<pre/>';
    }
  }
  //Relação de Agregação
  class Luta{
    private $desafiado;
    private $desafiante;
    private $rounds;
    private $aprovada;

    function __set($att, $valor){
      $this->$att = $valor;
    }

    function __get($att){
      return $this->$att;
    }
    
    function __construct(){
      $this->__set('aprovada', false);  
    }

    function marcarLuta($l1, $l2){
      if($l1->__get('categoria') === $l2->__get('categoria') && ($l1 != $l2)){
        $this->__set('aprovada', true);
        $this->__set('desafiado', $l1);
        $this->__set('desafiante', $l2);
      }else{
        $this->__set('aprovada', false);
        $this->__set('desafiado', NULL);
        $this->__set('desafiante', NULL);
      }
    }

    function lutar(){
      if($this->__get('aprovada')){
        $this->desafiado->apresentar($this->desafiado);
        $this->desafiante->apresentar($this->desafiante);
        $vencedor = rand(0, 2);
        switch($vencedor){
          case 0:
            echo'Empatouuu!!!';
            $this->desafiado->empatarLuta();
            $this->desafiante->empatarLuta();
          break;
          case 1:
            echo'Desafiado: '.$this->desafiado->__get('nome').' ganhouuu!!!';
            $this->desafiado->ganharLuta();
            $this->desafiante->perderLuta();
          break;
          case 2:
            echo'Desafiante: '.$this->desafiante->__get('nome').' ganhouuu!!!';
            $this->desafiante->ganharLuta();
            $this->desafiado->perderLuta();
          break;
        }
      }else
        echo'Luta não pode acontecer';
    }
  }
  
  $lutador = array();
  $lutador[0] = new Lutador('Pretty Boy','França', 31, 68.9, 1.75, 11, 3, 1);
  $lutador[1] = new Lutador('Putscript','Brasil', 29, 57.85, 1.68, 14, 2, 3);
  $lutador[2] = new Lutador('Snapshadow','EUA', 35, 80.9, 1.65, 12, 2, 1);
  $lutador[3] = new Lutador('Dead Code','Austrália', 28, 81.6, 1.93, 13, 0, 2);
  $lutador[4] = new Lutador('UFoCobol','Brasil', 37, 119.3, 1.70, 5, 4, 3);
  $lutador[5] = new Lutador('Nerdaart','EUA', 30, 105.7, 1.81, 12, 2, 4);
  
  $luta = new Luta();
  $luta->marcarLuta($lutador[0], $lutador[1]);
  $luta->lutar();

  abstract class Pessoa{
    private $nome;
    private $idade;
    private $sexo;
  
    function __set($att, $valor){
      $this->$att = $valor;
    }

    function __get($att){
      return $this->$att;
    }
  
    public final function fazerAniv(){
      $this->__set('idade', $this->__get('idade') + 1);
    }
  }
  
  class Visitante extends Pessoa{
  //Herança para implementação
  }

  class Aluno extends Pessoa{
    private $matricula;
    private $curso;
    //Herança para diferença
    public function pagarMensalidade(){
      echo 'Mensalidade Paga';
    }
  }

  class AlunoBolsista extends Aluno{
    private $bolsa;
    
    public final function renovarBolsa(){
      echo'Bolsa Renovada';
    }

    public function pagarMensalidade(){
      echo 'Mensalidade paga com desconto';
    }
  }

  abstract class AlunoBolsista{
    public $bolsa = 1;

    abstract function teste();
  }

  class Teste extends AlunoBolsista{
  
    function teste(){
      return $this->bolsa;
    }
  }

  $teste = new Teste();
  echo $teste->teste();

  abstract class Teste1{
    
    function __construct(){
      echo' Classe Teste1 criada ';
    }
  }

  class Teste2 extends Teste1{
    function __construct(){
      echo' Classe Teste2 criada';
      parent::__construct();
    }
  }

  $teste = new Teste2();


  class Teste1{

     protected function ola(){
      echo'ola1';
    }
  }

  class Teste2 extends Teste1{

    private function ola(){
      echo'ola2';
    }

    public function ola2(){
      $this->ola();
    }
  }

  $teste = new Teste2();

  $teste->ola2();

   class Animal {
    public static function makeSound(){
      echo "Animal";
    }
    
    public static function vocalize() {
      echo static::makeSound(); 
    }
  }
  
  
  
  class Dog extends Animal {
    public static function makeSound() {
      echo "Dog";
    }
  }
  
  Dog::vocalize();
*/

//  class Teste1{
//     public static $x;
//     const y = "ldfgn";

//    function getNome(){
//       return static::$x;
//     }

//     function setNome($valor){
//       self::$x = $valor;
//     }

    
//   }

//   $test1 = new Teste1();
//   echo'<br/>';
//   $test1->setNome(40);
//   echo $test1->getNome()."<br/>";
//   $test = new Teste1();
//   echo $test->getNome()."<br/>"; 
// class A {
//   public static function staticMethod() {
//     echo "I am static<br/>"; 
//   }
  
//   public function nonStaticMethod() {
//     echo "I am not static ";
//     self::staticMethod(); // This works nicely.
//   }
  
// }
// $a = new A();
// $a->nonStaticMethod();

  ?>
  <!-- <form action="" method="post">
    Nome:  <input type="text" name="nome" /><br/>
    <button type="submit" formaction="estudo.php?acao=insert">Enviar</button>
</form> -->


<form action="" method="post">
    <!-- Nome:  <input type="text" name="nome" /><br/>
    <button type="submit" name='botao1' value='enviar1'>Enviar1</button>
    <button type="submit" name='botao2' value='enviar2'>Enviar2</button> -->
    <select name="categoria" class="form-control">
                                            <option>Criação Usuário</option>
                                            <option>Impressora</option>
                                            <option>Hardware</option>
                                            <option>Software</option>
                                            <option>Rede</option>
                                         </select>
                                         <input type="submit" value="enviar">
</form> 
<?php 
  echo $_POST['categoria'];
?>


