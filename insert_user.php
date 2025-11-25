<?php
$nome = $_POST['nome']; //dados
$email = $_POST['email'];
$senha = $_POST['password'];

include 'conexao.php'; //conexao

$insert = "INSERT INTO usuario VALUE (NULL, '$nome', '$email', '$senha')"; //insere

$query = $conecta->query($insert);

if ($query == true){
    echo "<script>alert('Usuarios cadastrados com sucesso'); window.location.href = 'index.html'</script>";
}

?>