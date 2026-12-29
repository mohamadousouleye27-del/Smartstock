<?php
include_once("config.php");

$produits = $base->query("SELECT p.id, p.nom, p.prix, p.quantite, p.image, c.nom as categorie
FROM produits p
LEFT JOIN categorie c ON p.id_categorie = c.id
ORDER BY p.id DESC
");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/produits.css">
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
    <div class="ajout"><a href="detail_ajout.php">Ajouter_produits</a></div>

    <br>
    <div class="grid-produits">

    <?php while($p = $produits->fetch(PDO::FETCH_ASSOC)) { ?>

    

    <div class="produit-card">

        <?php if (!empty($p["image"])) { ?>
            <img src="../images/<?php echo $p["image"]; ?>" alt="<?php echo $p["nom"]; ?>" class="produit-image">
        <?php } else { ?>
            <div class="produit-image placeholder">
                <i class="fa-solid fa-box-open"></i>
            </div>
        <?php } ?>

        <h3><?php echo $p["nom"]; ?></h3>

        <p class="categorie"><?php echo $p["categorie"]; ?></p>

        <p class="prix"><?php echo $p["prix"]; ?> FCFA</p>

        <p class="stock">
            Stock : <?php echo $p["quantite"]; ?>
        </p>

        <!-- STATUT -->
        <?php if($p["quantite"] <= 5) { ?>
            <span class="badge danger">Stock faible</span>
        <?php } else { ?>
            <span class="badge ok">Disponible</span>
            <br>
        <?php } ?>

        <!-- ACTIONS -->
        <div class="actions">
            <a href="modifier_produit.php?id=<?php echo $p["id"]; ?>" class="btn edit">Modifier</a>
            <a href="supprimer_produit.php?id=<?php echo $p["id"]; ?>" class="btn delete">Supprimer</a>
        </div>

    </div>

    <?php } ?>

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