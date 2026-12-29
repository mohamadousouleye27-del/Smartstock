<?php

include_once("config.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    # code...
    $nom = $_POST["nom"];
    $prix = $_POST["prix"];
    $quantite = $_POST["quantite"];
    $catego = $_POST["categorie"];
    $image = null;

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
            } else {
                echo "Erreur lors de l'upload de l'image";
                exit();
            }
        } else {
            echo "Format d'image non autorisé (jpg, png, gif, webp uniquement)";
            exit();
        }
    }

    if (!empty($nom) && !empty($prix) && !empty($quantite) && !empty($catego)){
        # code...
        $sql = "INSERT INTO produits (nom,prix,quantite,id_categorie,image) VALUES (:nom,:prix,:quantite,:categorie,:image)";
        $stmt=$base->prepare($sql);

        $stmt->execute([
            ":nom"=>$nom,
            ":prix"=>$prix,
            ":quantite"=>$quantite,
            ":categorie"=>$catego,
            ":image"=>$image
        ]);

         echo "Produit ajouté avec succès";
        header("location: produits.php");

    } else {
        echo "Veuillez remplir tous les champs";
        header("location: detail_ajout.php");
    }

}