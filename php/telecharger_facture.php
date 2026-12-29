<?php
session_start();
include_once("config.php");

// charger dompdf
require_once '../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

if (!isset($_GET["id"])) {
    die("Aucune facture");
}

$id = $_GET["id"];

// 🔐 sécurité
if ($_SESSION["role"] == "admin") {

    $stmt = $base->prepare("SELECT c.*, cl.nom AS client, cl.email
        FROM commande c
        JOIN client cl ON c.id_client = cl.id
        WHERE c.id = :id
    ");
    $stmt->execute([":id"=>$id]);

} else {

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
    die("Accès refusé");
}

// 📦 produits
$produits = $base->prepare("SELECT p.nom, d.quantite, d.prix_unitaire, (d.quantite * d.prix_unitaire) as total
FROM details_commande d
JOIN produits p ON d.id_produits = p.id
WHERE d.id_commande = :id
");
$produits->execute([":id"=>$id]);

// 🧾 HTML du PDF
$html = '
<h1 style="text-align:center;">SMARTSTOCK</h1>

<p><strong>Date :</strong> '.$facture["date"].'</p>
<p><strong>Client :</strong> '.$facture["client"].'</p>
<p><strong>Email :</strong> '.$facture["email"].'</p>

<table border="1" width="100%" cellspacing="0" cellpadding="8">
<tr>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Prix</th>
    <th>Total</th>
</tr>';

while($p = $produits->fetch(PDO::FETCH_ASSOC)){
    $html .= '
    <tr>
        <td>'.$p["nom"].' . " " . date("H:i:s")</td>
        <td>'.$p["quantite"].'</td>
        <td>'.$p["prix_unitaire"].' FCFA</td>
        <td>'.$p["total"].' FCFA</td> 
    </tr>';
}

$html .= '</table>

<p><strong>Statut :</strong> ';
        
if($facture["etat"] == "en_cours"){
    $html .= '<span style="color:orange;font-weight:bold;">En cours</span>';
}
elseif($facture["etat"] == "cloture"){
    $html .= '<span style="color:green;font-weight:bold;">Clôturé</span>';
}
else{
    $html .= '<span style="color:red;font-weight:bold;">Annulé</span>';
}

$html .= '</p>

<h3 style="text-align:right;">Total : '.$facture["total"].' FCFA</h3>
';

// 🧠 génération PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 📥 téléchargement
$dompdf->stream("facture_".$id.".pdf", ["Attachment" => true]);