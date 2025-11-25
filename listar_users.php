<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> <!--Link entre o codigo e o site-->
<script src="https://kit.fontawesome.com/c0f408d1cc.js" crossorigin="anonymous"></script>
    <title>Listar usuário</title>
</head>
<body>
<?php
session_start();
if(isset($_SESSION['id_user'])) {
  $id = $_SESSION['id_user'];
  echo "seu ID é". $id;
}
else {
  echo "<script>alert('Você não logou'); window.location.href = 'index.html'</script>";
}
?>
<<nav class="navbar bg-dark border-bottom border-body" data-bs-theme="dark">>
  <div class="container-fluid bg-">
    <a class="navbar-brand" href="#">
      <img src="boo-dog.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
      
      Lista de Usuarios

    </a>
  </div>
</nav>
    <h1>Listar usuário</h1>

    <div class="container">
    <table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nome</th>
      <th scope="col">E-mail</th>
      <th scope="col">Senha</th>
      <th scope="col">Deletar</th>
      <th scope="col">Editar</th>
    </tr>
  </thead>
  <tbody>
    <?php
            include 'conexao.php'; //conexao

            $select = "SELECT * FROM usuario"; //verifica se é a pessoa
            
            $query = $conecta->query($select); //todos dados estão aqui
            while($resultado = $query->fetch_assoc()) { ?>
            <tr>
            <th scope="row">
                <?php echo $resultado['id'] ?></th>
            <td><?php echo $resultado['nome'] ?></td>
            <td><?php echo $resultado['email'] ?></td>
            <td><?php echo $resultado['senha'] ?></td>
            <td><i class="fa-solid fa-ghost" style="color:white"></i></td>
            <td><i class="fa-solid fa-skull" style="color:white"></i></td>
            </tr>

            <?php } ?>

    
    
  </tbody>
</table>
    </div>

    <!--<button type="button" class="btn btn-dark">Dark</button>-->

</body>
</html>