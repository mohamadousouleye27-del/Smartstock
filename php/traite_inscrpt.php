<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    # code...
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $mdp = $_POST["mdp"];
    $role = $_POST["role"]; 

    $verify="SELECT id FROM users WHERE email=:email";
    $check=$base->prepare($verify);
    $check->execute([
        ":email"=>$email
    ]);


    $connect = "SELECT id FROM users WHERE role=:role";
    $voir=$base->prepare($connect);
    $voir->execute([
         ":role"=>$role
    ]);


    if ($check->rowcount()>0) {
        # code...
        $_SESSION["error"]="email existe dejà";
        header("location:inscription.php");
        exit();
    }


    else if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($tel)) {
        # code...
        $sql = "INSERT INTO users (nom,prenom,email,tel,mdp,role) VALUES (:nom,:prenom,:email,:tel,:mdp,:role)";
        $stmt=$base->prepare($sql);
        $stmt->execute([
            ":nom"=>$nom,
            ":prenom"=>$prenom,
            ":email"=>$email,
            ":tel"=>$tel,
            ":mdp"=>$mdp,
            ":role"=>$role
        ]);
        //   header("location: connection.php");

        if ($role === "admin") {
            # code...
            $role = $_SESSION["role"];
            echo"inscription admin reussie";
        } elseif ($role === "vendeur") {
            # code...
            $role = $_SESSION["role"];
            echo"inscription vendeur reussie";
        }
       
        
    }


}
?>