<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "vendeur") {
    header("location: connection.php");
    exit();
}

$id_user = $_SESSION["id"];

$clients = $base->prepare("SELECT * FROM client 
WHERE id_users = :id
ORDER BY id DESC
");

$clients->execute([":id"=>$id_user]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/client.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    
<div class="container">

    <div class="gauche">

    <p class="desc">
    <a href="" class="menu-toggle blanc" style="color: white; margin-left:80%;"><i class="fa-solid fa-xmark  click" onclick="fermerMenu()"></i></a>
    <br><br>
        <i class="fa-solid fa-box-open"></i> <strong>SMARTSTOCK</strong>
    </p>
    <hr>

    <div class="lien" > <i class="fa-solid fa-house  icones"></i> <a href="acceuil_vendeur.php">Dashboard</a></div>
    <div class="lien" > <i class="fa-solid fa-users  icones"></i> <a href="clients_vendeur.php">Clients</a></div>
    <div class="lien" > <i class="fa-solid fa-bars  icones"></i> <a href="commande_vendeur.php">Commandes</a></div>
    <div class="lien">  <i class="fa-solid fa-book  icones"></i> <a href="factures_vendeur.php">Factures</a></div>
    <div class="lien" > <i class="fa-solid fa-power-off  icones"></i>  <a href="deconnection.php">Déconnection</a></div>

    </div>





    <div class="droite">

    <div class="haut">

        <span class="menu-toggle"><i class="fa-solid fa-bars" onclick="toggleMenu()"></i></span>

        <input type="search" placeholder="rechercher..." class="search">

        <span class="tete">Vendeur<i class="fa-solid fa-circle-user"></i></span>
    </div>
    
    <br>
    <div class="ajout"><a href="details_client.php">+ Ajouter_client</a></div>

    <div class="card full">

    <h3>Mes Clients</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>prenom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>

        <?php while($c = $clients->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td data-label="ID"><?php echo $c["id"]; ?></td>
            <td data-label="Prenom"><?php echo $c["prenom"]; ?></td>
            <td data-label="Nom"><?php echo $c["nom"]; ?></td>
            <td data-label="Email"><?php echo $c["email"]; ?></td>
            <td data-label="Telephone"><?php echo $c["tel"]; ?></td>

            <td data-label="Actions">
                <a href="modifier_client.php?id=<?php echo $c["id"]; ?>" class="btn edit">Modifier</a>
                <a href="supprimer_client.php?id=<?php echo $c["id"]; ?>" class="btn delete" onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
            </td>
        </tr>

        <?php } ?>

    </table>

    </div>
    </div>

</div>



<script>
    function toggleMenu(){
    document.querySelector(".gauche").classList.toggle("active");
}
function fermerMenu(){
    document.querySelector(".gauche").classList.remove("active");
}
</script>
    
</body>