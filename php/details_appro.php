<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

// sécuriser id
$id = $_GET["id"] ?? null;

if (!$id) {
    echo "ID invalide";
    exit();
}

// récupérer détails
$details = $base->prepare("SELECT p.nom, d.quantite, d.prix
FROM details_appro d
JOIN produits p ON d.id_produits = p.id
WHERE d.id_approvisionnement = :id
");

$details->execute([":id"=>$id]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Détails Approvisionnement</title>
    <link rel="stylesheet" href="../css/details_appro.css">
</head>
<body>

<h2>Détails de l'approvisionnement</h2>

<a href="approvisionnement.php">⬅ Retour</a>

<table border="1">
<tr>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Prix</th>
</tr>

<?php while($d = $details->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
    <td><?php echo $d["nom"]; ?></td>
    <td><?php echo $d["quantite"]; ?></td>
    <td><?php echo $d["prix"]; ?> FCFA</td>
</tr>
<?php } ?>

</table>

</body>
</html>