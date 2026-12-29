<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

// 📄 récupération des factures (commandes)
$factures = $base->query("SELECT 
c.id,
c.date,
c.total,
c.etat,
cl.nom AS client
FROM commande c
JOIN client cl ON c.id_client = cl.id
ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factures</title>
    <link rel="stylesheet" href="../css/factures.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- MENU -->
    <div class="gauche">
        <p class="desc">
    <a href="" class="menu-toggle blanc" style="color: white; margin-left:80%;"><i class="fa-solid fa-xmark  click" onclick="fermerMenu()"></i></a>
    <br><br>
            <i class="fa-solid fa-box-open"></i> <strong>SMARTSTOCK</strong>
        </p>
        <hr>
    <div class="lien" > <i class="fa-solid fa-house  icones"></i> <a href="acceuil_admin.php">Dashboard</a></div>
    <div class="lien" > <i class="fa-solid fa-box-archive  icones"></i> <a href="produits.php">Produits</a></div>
    <div class="lien" > <i class="fa-solid fa-table-list  icones"></i> <a href="categories.php">Catégories</a></div>
    <div class="lien" > <i class="fa-solid fa-truck  icones"></i> <a href="fournisseurs.php">Fournisseurs</a></div>
    <div class="lien" > <i class="fa-solid fa-cart-arrow-down  icones"></i> <a href="approvisionnement.php">Aprovisionnements</a></div>
    <div class="lien" > <i class="fa-solid fa-users  icones"></i> <a href="clients_admin.php">Clients</a></div>
    <div class="lien" > <i class="fa-solid fa-bars  icones"></i> <a href="commandes_admin.php">Commandes</a></div>
    <div class="lien">  <i class="fa-solid fa-book  icones"></i> <a href="factures.php">Factures</a></div>
    <div class="lien" > <i class="fa-solid fa-user-group  icones"></i>  <a href="utilisateurs.php">Utilisateurs</a></div>
    <div class="lien" > <i class="fa-solid fa-power-off  icones"></i>  <a href="deconnection.php">Déconnection</a></div>
    </div>
    
    <!-- CONTENU -->
    <div class="droite">

        <div class="haut">

            <span class="menu-toggle"><i class="fa-solid fa-bars" onclick="toggleMenu()"></i></span>

            <input type="search" placeholder="Rechercher..." class="search">
            
            <span class="tete">Admin <i class="fa-solid fa-user"></i></span>
        </div>

        <br>

        <div class="card full">
            <h3>Liste des Factures</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>

                <?php while($f = $factures->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td data-label="ID"><?php echo $f["id"]; ?></td>
                    <td data-label="Date"><?php echo $f["date"]; ?></td>
                    <td data-label="Client"><?php echo $f["client"]; ?></td>
                    <td data-label="Total"><?php echo $f["total"]; ?> FCFA</td>

                    <td data-label="Statut">
                        <?php if($f["etat"] == "en_cours") { ?>
                            <span class="en_cours">En cours</span>
                        <?php } elseif($f["etat"] == "cloture") { ?>
                            <span class="cloture">Clôturé</span>
                        <?php } else { ?>
                            <span class="annule">Annulé</span>
                        <?php } ?>
                    </td>

                    <td data-label="Actions">
                        <a href="voir_facture.php?id=<?php echo $f["id"]; ?>" class="btn view ">Voir </a>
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
</html>