<?php
session_start();
include_once("config.php");

// sécurité : uniquement admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("location: connection.php");
    exit();
}

// sécuriser l'id
$id = $_GET["id"] ?? null;

if (!$id) {
    echo "ID invalide";
    exit();
}


// 🔁 récupérer produits pour corriger stock
$stmt = $base->prepare("SELECT id_produits, quantite 
FROM details_appro 
WHERE id_approvisionnement = :id
");
$stmt->execute([":id"=>$id]);

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $update = $base->prepare("
        UPDATE produits 
        SET quantite = quantite - :qte 
        WHERE id = :id
    ");

    $update->execute([
        ":qte"=>$row["quantite"],
        ":id"=>$row["id_produit"]
    ]);
}


try {
    $base->beginTransaction();

    // 1️⃣ supprimer les détails (IMPORTANT)
    $stmt1 = $base->prepare(" DELETE FROM details_appro 
        WHERE id_approvisionnement = :id
    ");
    $stmt1->execute([":id"=>$id]);

    // 2️⃣ supprimer l'approvisionnement
    $stmt2 = $base->prepare("DELETE FROM approvisionnement 
        WHERE id = :id
    ");
    $stmt2->execute([":id"=>$id]);

    $base->commit();

    header("location: approvisionnement.php");

} catch (Exception $e) {

    $base->rollBack();
    echo "Erreur : " . $e->getMessage();
}
?>