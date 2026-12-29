<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

// récupérer id
$id = $_GET["id"] ?? null;

if (!$id) {
    echo "Commande invalide";
    exit();
}

// 🧾 infos commande
$cmd = $base->prepare("SELECT c.date, c.total, c.etat, cl.nom AS client
FROM commande c
JOIN client cl ON c.id_client = cl.id
WHERE c.id = :id
");

$cmd->execute([":id"=>$id]);
$commande = $cmd->fetch(PDO::FETCH_ASSOC);

// 📦 produits commandés
$details = $base->prepare("SELECT p.nom, d.quantite, d.prix_unitaire
FROM details_commande d
JOIN produits p ON d.id_produits = p.id
WHERE d.id_commande = :id
");

$details->execute([":id"=>$id]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Détails commande</title>
    <link rel="stylesheet" href="../css/voir_commande.css">
</head>
<body>

<div class="container">

<h2>Détails de la commande</h2>

<p><strong>Client :</strong> <?php echo $commande["client"]; ?></p>
<p><strong>Date :</strong> <?php echo $commande["date"]; ?></p>

<p><strong>Statut :</strong> 
<?php if($commande["etat"] == "en_cours") { ?>
    <span class="en_cours">En cours</span>
<?php } elseif($commande["etat"] == "cloture") { ?>
    <span class="cloture">Clôturé</span>
<?php } else { ?>
    <span class="annule">Annulé</span>
<?php } ?>
</p>

<hr>

<h3>Produits commandés</h3>

<table>
<tr>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Prix</th>
    <th>Total</th>
</tr>

<?php 
$total = 0;

while($d = $details->fetch(PDO::FETCH_ASSOC)) { 
    $sous_total = $d["quantite"] * $d["prix_unitaire"];
    $total += $sous_total;
?>

<tr>
    <td><?php echo $d["nom"]; ?></td>
    <td><?php echo $d["quantite"]; ?></td>
    <td><?php echo $d["prix_unitaire"]; ?> FCFA</td>
    <td><?php echo $sous_total; ?> FCFA</td>
</tr>

<?php } ?>

</table>

<h3 class="total">Total : <?php echo $total; ?> FCFA</h3>

<br>

<a href="commandes_admin.php">⬅ Retour</a>

</div>

</body>
</html>