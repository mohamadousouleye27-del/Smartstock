<?php
session_start();
include_once("config.php");

// sécurité admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("location: connection.php");
    exit();
}

$id = $_GET["id"] ?? null;

if (!$id) {
    echo "ID invalide";
    exit();
}

try {
    $base->beginTransaction();

    // supprimer détails commande liés
    $stmt1 = $base->prepare("DELETE FROM details_commande 
        WHERE id_produits = :id
    ");
    $stmt1->execute([":id"=>$id]);

    // supprimer détails appro liés
    $stmt2 = $base->prepare("DELETE FROM details_appro 
        WHERE id_produits = :id
    ");
    $stmt2->execute([":id"=>$id]);

    // récupérer l'image avant suppression
    $stmtImg = $base->prepare("SELECT image FROM produits WHERE id = :id");
    $stmtImg->execute([":id"=>$id]);
    $produit = $stmtImg->fetch(PDO::FETCH_ASSOC);

    // supprimer produit
    $stmt3 = $base->prepare("DELETE FROM produits 
        WHERE id = :id
    ");
    $stmt3->execute([":id"=>$id]);

    // supprimer le fichier image du serveur
    if (!empty($produit["image"]) && file_exists("../images/" . $produit["image"])) {
        unlink("../images/" . $produit["image"]);
    }

    $base->commit();

    header("location: produits.php");

} catch (Exception $e) {

    $base->rollBack();
    echo "Erreur : " . $e->getMessage();
}