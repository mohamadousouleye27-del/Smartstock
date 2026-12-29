<?php
include_once("config.php");

$id = $_GET["id"];

// vérifier commandes liées
$check = $base->prepare("SELECT COUNT(*) FROM commande WHERE id_users = :id");
$check->execute([":id"=>$id]);

if($check->fetchColumn() > 0){
    echo "Impossible de supprimer (lié à des commandes)";
    exit();
}

$delete = $base->prepare("DELETE FROM fournisseur WHERE id = :id");
$delete->execute([":id"=>$id]);

header("location: fournisseurs.php");