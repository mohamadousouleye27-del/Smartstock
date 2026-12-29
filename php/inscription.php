<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../css/inscription.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      
</head>

<body>
    <div class="form-container">
        
    <form action="Traite_inscrpt.php" method="post">
        <p style="color:red"><?php
        if (isset($_SESSION["error"])) {
            # code...
            echo$_SESSION["error"];
            session_destroy();
        }
        ?>
        </p>
        <h1>Inscription</h1>
        <hr>

    <div class="parent">

        <div class="bloc logo">
             <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>
        </div>
        <br>
        
        <div class="bloc  frm">
            
        <div class="form-group">
            <input type="text" name="nom" placeholder="Entrez votre nom">
        </div>
        <div class="form-group">
            <input type="text" name="prenom" placeholder="Entrez votre prenom">
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Donnez votre email">
        </div>
        <div class="form-group">
            <input type="number" name="tel" placeholder="Donnez votre numero de tel">
        </div>
        <div class="form-group">
            <input type="password" name="mdp" placeholder="Entrez un mot de passe">
        </div>
        <div class="form-group">
            <select name="role" id="">
            <option value="">Selectionnez votre rôle !!</option>
            <option value="admin">Admin</option>
            <option value="vendeur">Vendeur</option>
        </select>
        </div>
        <button type="submit" class="btn primary">S'inscrire</button>
        <span>Vous avez dejà un compte ?
            <a href="connection.php" style= "font-family: 'Monserrat';">se connecter</a>
        </span>
        </div>
        
    </div>

    </form>
     
    </div>
</body>
</html>