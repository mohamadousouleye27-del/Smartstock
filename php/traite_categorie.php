<?php
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $categorie = $_POST["categorie"];

    // Vérification simple
    if (!empty($categorie)) {

        $sql = "INSERT INTO categorie (nom) VALUES (:nom)";

        $stmt = $base->prepare($sql);

        $stmt->execute([
            ":nom" => $categorie
        ]);
        header("location: categories.php");

    } else {
        header("location: detail_catego.php");
    }
}
?>