<?php
include_once("config.php");

$users = $base->query("SELECT id, nom, email, role 
FROM users
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/user.css">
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
    <div class="ajout"><a href="details_user.php">+ Ajouter_Vendeur</a></div>


    <div class="card full">

    <h3>Liste des Utilisateurs</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>

        <?php while($u = $users->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td data-label="ID"><?php echo $u["id"]; ?></td>
            <td data-label="Nom"><?php echo $u["nom"]; ?></td>
            <td data-label="Email"><?php echo $u["email"]; ?></td>

            <!-- ROLE -->
            <td data-label="Role">
                <?php if($u["role"] == "admin") { ?>
                    <span class="badge admin">Admin</span>
                <?php } else { ?>
                    <span class="badge vendeur">Vendeur</span>
                <?php } ?>
            </td>

            <!-- ACTIONS -->
            <td data-label="Actions">
                <a href="modifier_utilisateur.php?id=<?php echo $u["id"]; ?>" class="btn edit">Modifier</a>
                <a href="supprimer_utilisateur.php?id=<?php echo $u["id"]; ?>" class="btn delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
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