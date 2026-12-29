<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    # code...
    $email = $_POST["email"];
    $password = $_POST["mdp"];

    $connect = "SELECT * FROM users WHERE email=:email";
    $stmt = $base->prepare($connect);
    $stmt->execute([
        ":email"=>$email 
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user["email"] == $email && $user["mdp"] == $password) {
        # code...
        if ($user["role"] === "admin") {
            # code...
            $_SESSION["role"] = $user["role"]; 
            $_SESSION["id"] = $user["id"];
            header("location: acceuil_admin.php");
        exit();

        } elseif ($user["role"] === "vendeur"){
            $_SESSION["role"] = $user["role"];
            $_SESSION["id"] = $user["id"];
            header("location: acceuil_vendeur.php");
        exit();

        }
        
    } else {
        # code...
        $_SESSION["error"]="email ou mot de passe incorrect";
        header("location: connection.php");
        exit();
    }
}

?>