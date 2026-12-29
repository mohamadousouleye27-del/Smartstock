<?php
include_once("config.php");

$clients = $base->query("SELECT id, nom, email, tel FROM client ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients Admin</title>
    <link rel="stylesheet" href="../css/client.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="gauche">
        <p class="desc">
            <a href="#" class="menu-toggle blanc" style="color:white; margin-left:80%;">
                <i class="fa-solid fa-xmark click" onclick="fermerMenu()"></i>
            </a>
            <br><br>
            <i class="fa-solid fa-box-open"></i> <strong>SMARTSTOCK</strong>
        </p>
        <hr>

        <div class="lien"><i class="fa-solid fa-house icones"></i> <a href="acceuil_admin.php">Dashboard</a></div>
        <div class="lien"><i class="fa-solid fa-box-archive icones"></i> <a href="produits.php">Produits</a></div>
        <div class="lien"><i class="fa-solid fa-table-list icones"></i> <a href="categories.php">Catégories</a></div>
        <div class="lien"><i class="fa-solid fa-truck icones"></i> <a href="fournisseurs.php">Fournisseurs</a></div>
        <div class="lien"><i class="fa-solid fa-cart-arrow-down icones"></i> <a href="approvisionnement.php">Approvisionnements</a></div>
        <div class="lien"><i class="fa-solid fa-users icones"></i> <a href="clients_admin.php">Clients</a></div>
        <div class="lien"><i class="fa-solid fa-bars icones"></i> <a href="commandes_admin.php">Commandes</a></div>
        <div class="lien"><i class="fa-solid fa-book icones"></i> <a href="factures.php">Factures</a></div>
        <div class="lien"><i class="fa-solid fa-user-group icones"></i> <a href="utilisateurs.php">Utilisateurs</a></div>
        <div class="lien"><i class="fa-solid fa-power-off icones"></i> <a href="deconnection.php">Déconnexion</a></div>
    </div>

    <!-- CONTENU -->
    <div class="droite">

        <div class="haut">
            <span class="menu-toggle">
                <i class="fa-solid fa-bars" onclick="toggleMenu()"></i>
            </span>

            <input type="search" placeholder="Rechercher..." class="search">

            <span class="tete">
                Admin <i class="fa-solid fa-circle-user"></i>
            </span>
        </div>

        <div class="ajout">
            <a href="details_client.php">+ Ajouter Client</a>
        </div>

        <div class="card full">
            <h3>Liste des Clients</h3>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($c = $clients->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td data-label="ID"><?php echo $c["id"]; ?></td>
                        <td data-label="Nom"><?php echo $c["nom"]; ?></td>
                        <td data-label="Email"><?php echo $c["email"]; ?></td>
                        <td data-label="Téléphone"><?php echo $c["tel"]; ?></td>

                        <td data-label="Action">
                            <div class="actions">
                                <a href="voir_client.php?id=<?php echo $c["id"]; ?>" class="btn voir">Voir</a>
                                <a href="modifier_client.php?id=<?php echo $c["id"]; ?>" class="btn edit">Modifier</a>
                                <a href="supprimer_client.php?id=<?php echo $c["id"]; ?>" class="btn delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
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