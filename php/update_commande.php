<?php
session_start();
include_once("config.php");

$id = $_POST["id"];
$total = $_POST["total"];
$etat = $_POST["etat"];

$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

// 🔧 Si une date a été fournie, on la convertit au format MySQL (YYYY-MM-DD HH:MM:SS)
if (!empty($_POST["date"])) {
    $date = str_replace("T", " ", $_POST["date"]) . ":00";
    $date_updatable = true;
} else {
    $date_updatable = false;
}

if ($role == "admin") {
    if ($date_updatable) {
        $sql = "UPDATE commande 
                SET date=:date, total=:total, etat=:etat 
                WHERE id=:id";
        $params = [
            ":date"=>$date,
            ":total"=>$total,
            ":etat"=>$etat,
            ":id"=>$id
        ];
    } else {
        $sql = "UPDATE commande 
                SET total=:total, etat=:etat 
                WHERE id=:id";
        $params = [
            ":total"=>$total,
            ":etat"=>$etat,
            ":id"=>$id
        ];
    }
} else {
    if ($date_updatable) {
        $sql = "UPDATE commande 
                SET date=:date, total=:total, etat=:etat 
                WHERE id=:id AND id_users=:user";
        $params = [
            ":date"=>$date,
            ":total"=>$total,
            ":etat"=>$etat,
            ":id"=>$id,
            ":user"=>$id_user
        ];
    } else {
        $sql = "UPDATE commande 
                SET total=:total, etat=:etat 
                WHERE id=:id AND id_users=:user";
        $params = [
            ":total"=>$total,
            ":etat"=>$etat,
            ":id"=>$id,
            ":user"=>$id_user
        ];
    }
}

$stmt = $base->prepare($sql);
$stmt->execute($params);

// redirection
if ($role == "admin") {
    header("location: commandes_admin.php");
} else {
    header("location: commande_vendeur.php");
}
exit();
?>