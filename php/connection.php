<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection</title>
    <link rel="stylesheet" href="../css/connection.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      
</head>
<body>
    
<div class="form-container">

<form action="Traite_connect.php" method="post">
        <p style="color:red"><?php
        if (isset($_SESSION["error"])) {
            # code...
            echo$_SESSION["error"];
            session_destroy();
        }
        ?>
        </p>
        <h1>Connection</h1>
        <hr>
        <br>
        <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>
        <br>
        <div class="form-group">
            <input type="email" name="email" placeholder="Entrez votre email">
        </div>
        <br>
        <div class="form-group">
            <input type="password" name="mdp" placeholder="Entrez un mot de passe">
        </div>
        <br>
        <button type="submit" class="btn primary">Se connecter</button>
        <br>
        <span>Vous n'avez pas de compte ?
            <a href="inscription.php" style= "font-family: 'Monserrat';">s'inscrire</a>
        </span>  
    </form>
</div>

</body>
</html>