<?php
session_start();
include_once("config.php");

$id = $_POST["id"];
$nom = $_POST["nom"];
$email = $_POST["email"];
$tel = $_POST["tel"];

$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

if ($role == "admin") {
    $sql = "UPDATE client SET prenom=:prenom,nom=:nom,email=:email,tel=:tel WHERE id=:id";
    $params = ["prenom"=>$nom,":nom"=>$nom, ":email"=>$email, ":tel"=>$tel, ":id"=>$id];

    header("location:clients_admin.php");
} else {
    // vendeur → seulement ses clients
    $sql = "UPDATE client SET prenom=:prenom,nom=:nom,email=:email,tel=:tel 
            WHERE id=:id AND id_users=:user";
    $params = [
        ":prenom"=>$prenom,
        ":nom"=>$nom,
        ":email"=>$email,
        ":tel"=>$tel,
        ":id"=>$id,
        ":user"=>$id_user
    ];

    header("location: clients_vendeur.php");
}

$stmt = $base->prepare($sql);
$stmt->execute($params);


exit();
?>