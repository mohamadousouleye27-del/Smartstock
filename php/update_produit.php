<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $prix = $_POST["prix"];
    $quantite = $_POST["quantite"];

    // Récupérer l'image actuelle
    $stmtImg = $base->prepare("SELECT image FROM produits WHERE id = :id");
    $stmtImg->execute([":id"=>$id]);
    $produit = $stmtImg->fetch(PDO::FETCH_ASSOC);
    $imageActuelle = $produit["image"] ?? null;

    $image = $imageActuelle;

    // Gestion de l'upload d'image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {
        $dossier = "../images/";
        $nomFichier = time() . "_" . basename($_FILES["image"]["name"]);
        $chemin = $dossier . $nomFichier;
        $typeFichier = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));

        // Extensions autorisées
        $extensions = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($typeFichier, $extensions)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $chemin)) {
                $image = $nomFichier;

                // Supprimer l'ancienne image si elle existe
                if ($imageActuelle && file_exists($dossier . $imageActuelle)) {
                    unlink($dossier . $imageActuelle);
                }
            } else {
                echo "Erreur lors de l'upload de l'image";
                exit();
            }
        } else {
            echo "Format d'image non autorisé (jpg, png, gif, webp uniquement)";
            exit();
        }
    }

    $stmt = $base->prepare("UPDATE produits 
        SET nom = :nom, prix = :prix, quantite = :quantite, image = :image 
        WHERE id = :id
    ");

    $stmt->execute([
        ":nom"=>$nom,
        ":prix"=>$prix,
        ":quantite"=>$quantite,
        ":image"=>$image,
        ":id"=>$id
    ]);

    header("location: produits.php");
}