<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    # code...
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $adresse = $_POST["adresse"];
    $id_user = $_SESSION["id"];

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($tel) && !empty($adresse)){
        # code...
        $sql = "INSERT INTO client (nom,prenom,email,tel,adresse,id_users) VALUES (:nom,:prenom,:email,:tel,:adresse,:user)";
        $stmt=$base->prepare($sql);

        $stmt->execute([
            ":nom"=>$nom,
            ":prenom"=>$prenom,
            ":email"=>$email,
            ":tel"=>$tel,
            ":adresse"=>$adresse,
            ":user"=>$id_user
        ]);

        if ($_SESSION["role"] === "admin") {
            # code...
            header("location: clients_admin.php");

        } elseif ($_SESSION["role"] === "vendeur") {
            # code...
             header("location: clients_vendeur.php");
        } else{
            echo"<p style='color:red;'>Erreur de roles</p>";
             header("location: details_client.php");
        }

    }

}