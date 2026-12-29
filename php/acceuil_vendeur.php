<?php
session_start();
include_once("config.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "vendeur") {
    header("location: connection.php");
    exit();
}

$id_user = $_SESSION["id"];

$stmt = $base->prepare("SELECT COUNT(*) FROM commande WHERE id_users = :id");
$stmt->execute([":id"=>$id_user]);
$total_cmd = $stmt->fetchColumn();

// clients (optionnel global)
$total_clients = $base->query("SELECT COUNT(*) FROM client")->fetchColumn();

// ⚠️ Stock critique (ex: quantité < 5)
$seuilCritique = $base->query("SELECT COUNT(*) FROM produits WHERE quantite < 5")->fetchColumn();


// chiffre d’affaire
$stmt = $base->prepare("SELECT SUM(total) FROM commande WHERE id_users = :id");
$stmt->execute([":id"=>$id_user]);
$ca = $stmt->fetchColumn() ?? 0;


// 📦 nombre de commandes
$nb_cmd = $base->prepare("SELECT COUNT(*) as total FROM commande WHERE id_users = :id
");
$nb_cmd->execute([":id"=>$id_user]);
$nb_cmd = $nb_cmd->fetch(PDO::FETCH_ASSOC)["total"];

// 📅 ventes du jour
$today = $base->prepare("SELECT SUM(total) as total FROM commande 
WHERE id_users = :id AND DATE(date) = CURDATE()
");
$today->execute([":id"=>$id_user]);
$today = $today->fetch(PDO::FETCH_ASSOC)["total"] ?? 0;

// 🧾 dernières commandes
$recent = $base->prepare("SELECT c.*, cl.nom AS client
FROM commande c
JOIN client cl ON c.id_client = cl.id
WHERE c.id_users = :id
ORDER BY c.id DESC
LIMIT 5
");

$recent->execute([":id"=>$id_user]);

$stats = $base->prepare("SELECT 
    DATE(date) as jour,
    COUNT(*) as nb_commandes,
    SUM(total) as total
FROM commande
WHERE id_users = :id
GROUP BY DATE(date)
ORDER BY jour DESC
");

$stats->execute([":id"=>$id_user]);


$stmt = $base->prepare("SELECT prenom, nom, email, role FROM users WHERE id = :id");
$stmt->execute([":id"=>$_SESSION["id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/vendeur.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    
<div class="container">

    <div class="gauche">

    <p class="desc">
    <a href="" class="menu-toggle blanc" style="color: white; margin-left:80%;"><i class="fa-solid fa-xmark  click" onclick="fermerMenu()"></i></a>
    <br>
    <br><br>
    <i class="fa-solid fa-box-open"></i> <strong>SMARTSTOCK</strong></p>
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

        <span class="tete" onclick="openModal()">
            <?php echo $_SESSION["role"]; ?>
            <i class="fa-solid fa-circle-user"></i>
       </span>
    <div id="userModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">&times;</span>

        <h2>Mon Profil</h2>
        <hr>

        <p><strong>Prénom :</strong> <?php echo $user["prenom"]; ?></p>
        <p><strong>Nom :</strong> <?php echo $user["nom"]; ?></p>
        <p><strong>Email :</strong> <?php echo $user["email"]; ?></p>

        <p class="status">🟢 En ligne</p>

        <a href="deconnection.php" class="logout">Se déconnecter</a>

    </div>
    </div>

    </div>

    <div class="petit">
        <div class="enfant">
        <span class="tete" style="text-align:center;color:blue;"><i class="fa-solid fa-users"></i>Clients</span>
        <hr>
        <h3><?php echo $total_clients; ?></h3>
        </div>
        <div class="enfant">
            <span class="tete" style="text-align:center;color:green;"><i class="fa-solid fa-bars"></i>Commandes</span>
            <hr>
            <h3><?php echo $total_cmd; ?></h3>
        </div>
        <div class="enfant">
        <span class="tete" style="text-align:center;color:red;"><i class="fa-solid fa-triangle-exclamation"></i>Seuil critique</span>
        <hr>
            <h2><?php echo $seuilCritique; ?></h2>
        </div>
    </div>


    <div class="milieu">
        <br>
        <p>Mes Ventes</p>
        <h3 style="text-align:center;color:blue;"><?php echo $ca; ?> FCFA</h3>
        <p style="text-align:center;color:blue;">Chiffre d'affaires</p>
        <hr>

        <h3>Évolution des ventes</h3>
        <table>

        <tr>
            <th>Date</th>
            <th>Commandes</th>
            <th>Total ventes</th>
            <th>Moyenne</th>
        </tr>

        <?php while($s = $stats->fetch(PDO::FETCH_ASSOC)) { 
            $moyenne = ($s["nb_commandes"] > 0) ? $s["total"] / $s["nb_commandes"] : 0;
        ?>

        <tr>
            <td><?php echo date("d/m/Y", strtotime($s["jour"])); ?></td>
            <td><?php echo $s["nb_commandes"]; ?></td>
            <td><?php echo $s["total"]; ?> FCFA</td>
            <td><?php echo round($moyenne); ?> FCFA</td>
        </tr>

        <?php } ?>

    </table>

    </div>

    
    <br><br>
    <div class="bas">
    <br>
    <h3>Dernières ventes</h3>
    <br>
    <hr>

    <table>

        <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
        </tr>

        <?php while($c = $recent->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td>
            <?php echo !empty($c["date"]) 
                ? date("d/m/Y H:i", strtotime($c["date"])) 
                : "N/A"; ?>
            </td>
            <td><?php echo $c["client"]; ?></td>
            <td><?php echo $c["total"]; ?> FCFA</td>

            <td>
                <?php if($c["etat"] == "en_cours") { ?>
                    <span class="en_cours">En cours</span>
                <?php } elseif($c["etat"] == "cloture") { ?>
                    <span class="cloture">Clôturé</span>
                <?php } else { ?>
                    <span class="annule">Annulé</span>
                <?php } ?>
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

<script>
function openModal(){
    document.getElementById("userModal").style.display = "block";
}

function closeModal(){
    document.getElementById("userModal").style.display = "none";
}

// fermer si clique dehors
window.onclick = function(e){
    let modal = document.getElementById("userModal");
    if(e.target == modal){
        modal.style.display = "none";
    }
}
</script>

</body>
</html>