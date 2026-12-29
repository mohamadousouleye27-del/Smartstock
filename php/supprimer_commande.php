<?php
session_start();
include_once("config.php");

$id = $_GET["id"];
$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

if ($role == "admin") {
    $stmt = $base->prepare("DELETE FROM commande WHERE id = :id");
    $stmt->execute([":id"=>$id]);
} else {
    $stmt = $base->prepare("DELETE FROM commande 
        WHERE id = :id AND id_users = :user
    ");
    $stmt->execute([
        ":id"=>$id,
        ":user"=>$id_user
    ]);
}

// redirection
if ($role == "admin") {
    header("location: commandes_admin.php");
} else {
    header("location: commande_vendeur.php");
}
exit();
?>