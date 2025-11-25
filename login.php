<?php
$email = $_POST['email'];//dados
$senha = $_POST['password'];

include 'conexao.php'; //conexao

$select = "SELECT * FROM usuario WHERE email = '$email'"; //verifica se é a pessoa

$query = $conecta->query($select); //todos dados estão aqui

$resultado = $query->fetch_assoc(); //fetch_assoc pega o primeiro reguistro digitado, coloca tudo na var e transforma em uma array 


$email_banco = $resultado['email'];
$senha_banco = $resultado['senha'];

if ($email == $email_banco && $senha == $senha_banco){
    session_start(); //restringe acesso por meio do ID
    $_SESSION['id_user'] = $resultado['id'];
    header('location: listar_users.php');
}
else {
   echo "<script>alert('Usuarios ou senha inválida'); window.location.href = 'index_login.html'</script>";
}

?>

user