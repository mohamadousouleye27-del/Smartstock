<?php

include_once("config.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    # code...
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $mdp = $_POST["mdp"];

    $verify="SELECT id FROM users WHERE email=:email";
    $check=$base->prepare($verify);
    $check->execute([
        ":email"=>$email
    ]);

    if ($check->rowcount()>0) {
        # code...
        $_SESSION["error"]="email existe dejà";
        header("location:details_user.php");
        exit();
    }

    else if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($tel) && !empty($mdp)){
        # code...
        $sql = "INSERT INTO users (nom,prenom,email,tel,mdp,role) VALUES (:nom,:prenom,:email,:tel,:mdp,:role)";
        $stmt=$base->prepare($sql);

        $stmt->execute([
            ":nom"=>$nom,
            ":prenom"=>$prenom,
            ":email"=>$email,
            ":tel"=>$tel,
            ":mdp"=>$mdp,
            ":role"=>"vendeur"
        ]);

        header("location: utilisateurs.php");

    } else {
        header("location: details_user.php");
    }

}