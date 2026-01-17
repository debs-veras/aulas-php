<?php 
  $dsn = 'mysql:host=localhost; dbname=estudo';
  $usuario = 'root';
  $senha = '';
  try{
    $conexao = new PDO($dsn, $usuario, $senha);
    
  //   $query = 'create table if not exists tb_usuarios(
  //     id_usuario int not null primary key auto_increment,
  //     nome varchar(50) not null,
  //     email varchar(100) not null,
  //     senha varchar(32) not null 
  //   )';
  //   $retorno = $conexao->exec($query);
  //   echo 'Retorno: '.$retorno.'<br/>';  
  //   $query = 'insert into tb_usuarios(nome, email, senha)
  //             values("Débora Hellen", "deboraveras2014@hotmail.com", "123456789")';
            
  //   $retorno = $conexao->exec($query);
  //   echo 'Retorno:'. $retorno;
  // $query = 'select * from tb_usuarios';
  // $query2 = 'select * from tb_usuarios where id_usuario = 1';

  // $stml = $conexao->query($query);
  // $lista = $stml->fetchAll(PDO::FETCH_ASSOC); //OU FETCH NUM OU BOTH OU OBJ
  // $stml = $conexao->query($query2);
  // $usuario = $stml->fetch(PDO::FETCH_OBJ);
  // echo'<pre>';
  //   print_r($lista);
  // echo '</pre>';
  // echo $lista[0]['nome'].'<br/>';
  // echo $usuario->email; 
  if(!empty($_POST['usuario']) && !empty($_POST['senha'])){
    $query = "select * from tb_usuarios where ";
    $query .= " email = '{$_POST['usuario']}' "; 
    $query .= " AND senha = '{$_POST['senha']}' ";
    echo $query;
    $stml = $conexao->query($query);
    $usuario = $stml->fetch(PDO::FETCH_OBJ);
    echo'<pre>';
    print_r($usuario);
    echo '</pre>';
  }
  }catch(PDOException $e){
    echo'Erro: '.$e->getCode().' Mensagem: '.$e->getMessage();
  }
  
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="post" action="conexaoPhpMysql.php">
    <input type="text" placeholder="Usuario" name="usuario" id="">
    <input type="password" placeholder="Senha" name="senha" id="">
    <button type="submit">Entrar</button>
  </form>
</body>
</html>