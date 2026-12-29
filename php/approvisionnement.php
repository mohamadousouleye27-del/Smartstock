<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

// requête
$appros = $base->query("SELECT 
    a.id,
    a.date,
    f.nom AS fournisseur,
    u.email AS utilisateur,
    COUNT(d.id) as total_produits
FROM approvisionnement a
JOIN fournisseur f ON a.id_fournisseur = f.id
JOIN users u ON a.id_users = u.id
LEFT JOIN details_appro d ON d.id_approvisionnement = a.id
GROUP BY a.id
ORDER BY a.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Approvisionnement</title>
    <link rel="stylesheet" href="../css/appro.css">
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
    <div class="ajout"><a href="ajouter_appro.php">+ Ajouter_Approvisionnement</a></div>


    <div class="card full">

   <h2>Liste des Approvisionnements</h2>

<a href="ajouter_appro.php">+ Ajouter</a>

<table>
<tr>
    <th>Date</th>
    <th>Fournisseur</th>
    <th>Utilisateur</th>
    <th>Produits</th>
    <th>Statut</th>
    <th>Actions</th>
</tr>

<?php while($a = $appros->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
    <td data-label="Date"><?php echo $a["date"]; ?></td>
    <td data-label="Fournisseur"><?php echo $a["fournisseur"]; ?></td>
    <td data-label="Utilisateur"><?php echo $a["utilisateur"]; ?></td>
    <td data-label="Produits"><?php echo $a["total_produits"]; ?></td>

    <td data-label="Statut">
        <?php if($a["total_produits"] == 0) { ?>
            <span class="annule">Vide</span>
        <?php } else { ?>
            <span class="cloture">Validé</span>
        <?php } ?>
    </td>

    <td data-label="Actions">
        <a class="voir" href="details_appro.php?id=<?php echo $a["id"]; ?>">Voir</a>
        <a class="delete" href="supprimer_appro.php?id=<?php echo $a["id"]; ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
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