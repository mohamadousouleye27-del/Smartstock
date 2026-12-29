<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

// 📦 Stats
$totalProduits = $base->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$totalClients = $base->query("SELECT COUNT(*) FROM client")->fetchColumn();
$totalCommandes = $base->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$seuilCritique = $base->query("SELECT COUNT(*) FROM produits WHERE quantite < 5")->fetchColumn();
$chiffreAffaire = $base->query("SELECT SUM(total) FROM commande")->fetchColumn() ?? 0;

// 📊 Initialiser les 12 mois à 0
$moisData = [];
for ($i = 1; $i <= 12; $i++) {
    $moisData[$i] = 0; // ⚠️ on utilise des entiers (1 → 12)
}

// 📥 récupérer ventes
$ventes = $base->query("
    SELECT MONTH(date) as mois, SUM(total) as total
    FROM commande
    WHERE date IS NOT NULL
    GROUP BY MONTH(date)
");

while ($row = $ventes->fetch(PDO::FETCH_ASSOC)) {

    $mois = (int)$row["mois"]; // ⚠️ conversion en entier

    if ($mois >= 1 && $mois <= 12) {
        $moisData[$mois] = $row["total"];
    }
}

// 📌 noms des mois
$moisNoms = ["Jan","Fév","Mar","Avr","Mai","Juin","Juil","Août","Sep","Oct","Nov","Déc"];

// 📊 construire labels + data
$labels = $moisNoms;
$data = array_values($moisData);

// 👤 user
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
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>
    
<div class="container">

    <div class="gauche">

    <span class="desc">
    <a href="" class="menu-toggle blanc" style="color: white; margin-left:80%;"><i class="fa-solid fa-xmark  click" onclick="fermerMenu()"></i></a>
    <br>
    <i class="fa-solid fa-box-open"></i> <strong>SMARTSTOCK</strong>
    </span>
    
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

        <span class="tete" onclick="openModal()">
            <?php echo $_SESSION["role"]; ?>
            <i class="fa-solid fa-circle-user"></i>
        </span>
    <div id="userModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">&times;</span>

        <h2>Mon Profil</h2>
        <hr>

        <p><strong>Nom :</strong> <?php echo $user["prenom"]; ?></p>
        <p><strong>Prénom :</strong> <?php echo $user["nom"]; ?></p>
        <p><strong>Email :</strong> <?php echo $user["email"]; ?></p>

        <p class="status">🟢 En ligne</p>

        <a href="deconnection.php" class="logout">Se déconnecter</a>

    </div>
    </div> 

    </div>

    <div class="petit">
        <div class="enfant">
        <span class="tete" style="text-align:center;color:blue;"><i class="fa-solid fa-box-archive"></i>Produits</span>
        <hr>
        <h2><?php echo $totalProduits; ?></h2>
        </div>
        <div class="enfant">
        <span class="tete" style="text-align:center;color:yellowgreen;"><i class="fa-solid fa-users"></i>Clients</span>
        <hr>
        <h2><?php echo $totalClients; ?></h2>
        </div>
        <div class="enfant">
            <span class="tete" style="text-align:center;color:yellow;"><i class="fa-solid fa-bars"></i>Commandes</span>
            <hr>
            <h2><?php echo $totalCommandes; ?></h2>
        </div>
        <div class="enfant">
            <span class="tete" style="text-align:center;color:red;"><i class="fa-solid fa-triangle-exclamation"></i>Seuil-critique</span>
            <hr>
            <h2><?php echo $seuilCritique; ?></h2>
        </div>
    </div>


    <div class="milieu">
        
        <p>Ventes Mensuelles</p>

        <h2 style="text-align:center;color:blue;">
        <?php echo $chiffreAffaire ?? 0; ?> FCFA
        </h2>
        <hr>

        <canvas id="chartVente"></canvas>

    </div>
    
    <br><br>

    <div class="bas">
         <p>Dernières Commandes</p>
          <br>
         <hr>
    <table style=border:1>
        <tr>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
        </tr>

    <?php
            $cmds = $base->query("SELECT c.total, c.etat, cl.nom
        FROM commande c
        JOIN client cl ON c.id_client = cl.id
        ORDER BY c.id DESC
        LIMIT 5
        ");

    while($c = $cmds->fetch(PDO::FETCH_ASSOC)) {
    ?>
        <tr>
            <td data-label="nom"><?php echo $c["nom"]; ?></td>
            <td data-label="total"><?php echo $c["total"]; ?></td>
            <td data-label="etat">
                <span class="<?php echo $c["etat"]; ?>">
                    <?php echo ucfirst(str_replace("_", " ", $c["etat"])); ?>
                </span>
            </td>
        </tr>
    <?php } ?>

    </table>
    </div>


    </div>


</div>




<script>

let ctx = document.getElementById("chartVente");

new Chart(ctx, {
    type: "line",
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: "Chiffre d'affaires (FCFA)",
            data: <?php echo json_encode($data); ?>,
            tension: 0.4, // courbe douce
            fill: true,
            borderWidth: 3,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});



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