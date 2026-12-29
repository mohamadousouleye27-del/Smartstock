<?php
session_start();
include_once("config.php");

$id = $_GET["id"];
$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

if ($role == "admin") {
    $stmt = $base->prepare("DELETE FROM client WHERE id = :id");
    $stmt->execute([":id"=>$id]);
} else {
    // vendeur → seulement ses clients
    $stmt = $base->prepare("DELETE FROM client 
        WHERE id = :id AND id_users = :user
    ");
    $stmt->execute([
        ":id"=>$id,
        ":user"=>$id_user
    ]);
}

header("location: clients_vendeur.php");
exit();
?>