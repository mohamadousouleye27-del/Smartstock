<?php

include_once("config.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    # code...
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $adresse = $_POST["adresse"];

    if (!empty($nom) && !empty($email) && !empty($tel) && !empty($adresse)){
        # code...
        $sql = "INSERT INTO fournisseur (nom,email,tel,adresse) VALUES (:nom,:email,:tel,:adresse)";
        $stmt=$base->prepare($sql);

        $stmt->execute([
            ":nom"=>$nom,
            ":email"=>$email,
            ":tel"=>$tel,
            ":adresse"=>$adresse
        ]);

        header("location: fournisseurs.php");

    } else {
        header("location: details_fournisseur.php");
    }

}