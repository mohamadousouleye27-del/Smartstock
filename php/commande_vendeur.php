<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "vendeur") {
    header("location: connection.php");
    exit();
}

$id_user = $_SESSION["id"];

$commandes = $base->prepare("SELECT 
    c.id,
    c.date,
    c.total,
    c.etat,
    cl.nom AS client
FROM commande c
JOIN client cl ON c.id_client = cl.id
WHERE c.id_users = :id
ORDER BY c.id DESC
");

$commandes->execute([":id"=>$id_user]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/commande.css">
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
    <div class="ajout"><a href="details_commandes.php">+ Ajouter_commande</a></div>

    <div class="card full">

    <h3>Mes Commandes</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php while($c = $commandes->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td data-label="ID"><?php echo $c["id"]; ?></td>
            <td data-label="Date"><?php echo $c["date"]; ?></td>
            <td data-label="Client"><?php echo $c["client"]; ?></td>
            <td data-label="Total"><?php echo $c["total"]; ?> FCFA</td>

            <!-- STATUT -->
            <td data-label="Statut">
                <?php if($c["etat"] == "en_cours") { ?>
                    <span class="en_cours">En cours</span>
                <?php } elseif($c["etat"] == "cloture") { ?>
                    <span class="cloture">Clôturé</span>
                <?php } else { ?>
                    <span class="annule">Annulé</span>
                <?php } ?>
            </td>

            <!-- ACTIONS -->
            <td data-label="Actions">
                <a href="modifier_commande.php?id=<?php echo $c["id"]; ?>" class="btn edit">Modifier</a>
                <br><br>
                <a href="supprimer_commande.php?id=<?php echo $c["id"]; ?>" 
                   class="btn delete"
                   onclick="return confirm('Supprimer cette commande ?')">
                   Supprimer
                </a>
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