<?php
include_once("config.php");

$fournisseurs = $base->query("
SELECT f.id, f.nom, f.email, f.tel,
COUNT(a.id) as total_appro
FROM fournisseur f
LEFT JOIN approvisionnement a ON a.id_fournisseur = f.id
GROUP BY f.id
ORDER BY f.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/fournisseur.css">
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





    <div class="droite">

    <div class="haut">

        <span class="menu-toggle"><i class="fa-solid fa-bars" onclick="toggleMenu()"></i></span>

        <input type="search" placeholder="rechercher..." class="search">

        <span class="tete">Admin<i class="fa-solid fa-circle-user"></i></span>
    </div>
    
    <br>
    <div class="ajout"><a href="details_fournisseur.php">+ Ajouter_fournisseur</a></div>

    <div class="card full">

    <h3>Liste des Fournisseurs</h3>

    <table>

        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Approvisionnements</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php while($f = $fournisseurs->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td data-label="Nom"><?php echo $f["nom"]; ?></td>
            <td data-label="Email"><?php echo $f["email"]; ?></td>
            <td data-label="Telephone"><?php echo $f["tel"]; ?></td>
            <td data-label="Approvisionnements"><?php echo $f["total_appro"]; ?></td>

            <!-- STATUT -->
            <td data-label="Statut">
                <?php if($f["total_appro"] == 0) { ?>
                    <span class="annule">Inactif</span>
                <?php } else { ?>
                    <span class="cloture">Actif</span>
                <?php } ?>
            </td>

            <!-- ACTIONS -->
            <td data-label="Actions">
                <a href="modifier_fournisseur.php?id=<?php echo $f["id"]; ?>" class="btn edit">Modifier</a>
                <a href="supprimer_fournisseur.php?id=<?php echo $f["id"]; ?>" class="btn delete">Supprimer</a>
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