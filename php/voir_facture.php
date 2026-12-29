<?php
session_start();
include_once("config.php");

if (!isset($_GET["id"])) {
    echo "Aucune facture sélectionnée";
    exit();
}

$id = $_GET["id"];
$id_user = $_SESSION["id"];

// 🔐 sécurité + infos facture

if($_SESSION["role"] == "admin"){

    // ✅ ADMIN → accès à toutes les factures
    $stmt = $base->prepare("SELECT c.*, cl.nom AS client, cl.email
        FROM commande c
        JOIN client cl ON c.id_client = cl.id
        WHERE c.id = :id
    ");

    $stmt->execute([":id"=>$id]);

} else {

    // ✅ VENDEUR → seulement ses factures
    $stmt = $base->prepare("SELECT c.*, cl.nom AS client, cl.email
        FROM commande c
        JOIN client cl ON c.id_client = cl.id
        WHERE c.id = :id AND c.id_users = :user
    ");

    $stmt->execute([
        ":id"=>$id,
        ":user"=>$_SESSION["id"]
    ]);
}

$facture = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$facture){
    echo "Accès refusé";
    exit();
}

// 📦 produits
$produits = $base->prepare("SELECT p.nom, d.quantite, d.prix_unitaire, (d.quantite * d.prix_unitaire) as total
FROM details_commande d
JOIN produits p ON d.id_produits = p.id
WHERE d.id_commande = :id
");

$produits->execute([":id"=>$id]);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Facture</title>

<style>
body{
    font-family: Arial;
    padding: 30px;
}

.facture{
    max-width: 800px;
    margin: auto;
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 10px;
}

h1{
    text-align: center;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td{
    border: 1px solid #ddd;
    padding: 10px;
}

th{
    background: #f4f4f4;
}

.total{
    text-align: right;
    font-size: 18px;
    margin-top: 20px;
}

.btns{
    margin-top: 20px;
    text-align: center;
}

button, a{
    padding: 10px 15px;
    margin: 5px;
    border: none;
    background: #3498db;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
}

.en_cours{
    background: #f39c12;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.cloture{
    background: #2ecc71;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.annule{
    background: #e74c3c;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}
</style>

</head>
<body>

<div class="facture" id="zonePrint">

    <h1>SMARTSTOCK</h1>

    <p><strong>Date :</strong> <?php echo $facture["date"]; ?></p>
    <p><strong>Client :</strong> <?php echo $facture["client"]; ?></p>
    <p><strong>Email :</strong> <?php echo $facture["email"]; ?></p>

    <table>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>Total</th>
        </tr>

        <?php while($p = $produits->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?php echo $p["nom"]; ?></td>
            <td><?php echo $p["quantite"]; ?></td>
            <td><?php echo $p["prix_unitaire"]; ?> FCFA</td>
            <td><?php echo $p["total"]; ?> FCFA</td>
        </tr>
        <?php } ?>
    </table>

    <p>
        <strong>Statut :</strong> 
        <?php 
        if($facture["etat"] == "en_cours"){
            echo '<span class="en_cours">En cours</span>';
        }
        elseif($facture["etat"] == "cloture"){
            echo '<span class="cloture">Cloturé</span>';
        }
        else{
            echo '<span class="annule">Annulé</span>';
        }
        ?>
    </p>

    <div class="total">
        <strong>Total : <?php echo $facture["total"]; ?> FCFA</strong>
    </div>

</div>

<div class="btns">
    <button onclick="imprimer()">🖨️ Imprimer</button>
    <a href="telecharger_facture.php?id=<?php echo $id; ?>">⬇️ Télécharger PDF</a>
    <br><br>
    <a href="<?php 
        echo ($_SESSION["role"] == "admin") 
        ? 'factures.php' 
        : 'factures_vendeur.php'; 
    ?>">
    ⬅ Retour
    </a>
</div>


<script>
function imprimer(){
    window.print();
}
</script>

</body>
</html>