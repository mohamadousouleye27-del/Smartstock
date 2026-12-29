<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/details_user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     
</head>
<body>
    <div class="form-container">
        
    <form action="traite_user.php" method="post">
        <h1>Ajouter_Vendeur</h1>
        <hr>
        <p style="color:red"><?php
        if (isset($_SESSION["error"])) {
            # code...
            echo$_SESSION["error"];
            session_destroy();
        }
        ?>
        </p>
        <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>
        <br>
        <div class="form-group">
            <input type="text" name="nom" placeholder="Entrez le nom du vendeur">
        </div>
        <div class="form-group">
            <input type="text" name="prenom" placeholder="Entrez le prenom du vendeur">
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Donnez l'email du vendeur">
        </div>
        <div class="form-group">
            <input type="number" name="tel" placeholder="Donnez le N° de tel du vendeur">
        </div>
        <div class="form-group">
            <input type="password" name="mdp" placeholder="Entrez un mot de passe">
        </div>
        <button type="submit" class="btn primary">Ajouter</button>
        <br>
    </form>

    </div>
</body>
</html>