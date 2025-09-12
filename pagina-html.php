<?php 
$faculdade = "Fatec Jahu";



?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML + PHP</title>

    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
 <h1>PHP + HTML</h1>
 <a href="https://fatecjahu.edu.br/" class="btn btn-success" target="_blank"><?php echo $faculdade;?></a>

<?php 
$local = "Rua Frei Galvão s/n - Jaú-SP";
$foto = "https://tse3.mm.bing.net/th/id/OIP.UaXY-GZWHPb_arwGCQuVlgHaDQ?r=0&rs=1&pid=ImgDetMain&o=7&rm=3";
$telefone = "(14) 3624-8280";
$email = "contato@fatecjahu.edu.br";
$html = "<div class='alert alert-info mx-5' role='alert'>
  $faculdade
</div>";
echo $html;
?>
<div class="card" style="width: 18rem;">
  <img src="<?= $foto ?>" class="card-img-top" alt="<?php echo $faculdade; ?>">
  <div class="card-body">
    <h5 class="card-title"><?php echo $faculdade?></h5>
    <p class="card-text">Local: <?php echo $local?></p>
    <p class="card-text">Telefone: 
        <a href="tel"><?php echo $telefone?></a></p>
    <p class="card-text">Email: <a href="mailto"><?php echo $email?></a></p>
    <a href="https://fatecjahu.edu.br/" class="btn btn-primary" target="_blank">fatec jahu</a>
  </div>
</div>






 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>

</html>