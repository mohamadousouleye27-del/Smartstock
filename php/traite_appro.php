<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["id"])) {
    header("location: connection.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = $_POST["date"] . " " . date("H:i:s");
    $email = $_POST["email_fournisseur"];
    $user = $_SESSION["id"];

    $produits = $_POST["produit"];
    $quantites = $_POST["quantite"];
    $prix = $_POST["prix"];

    try {

        $base->beginTransaction();

        // 🔍 récupérer ID fournisseur via email
        $stmtF = $base->prepare("SELECT id FROM fournisseur WHERE email = :email");
        $stmtF->execute([":email"=>$email]);
        $fournisseur = $stmtF->fetch(PDO::FETCH_ASSOC);

        if (!$fournisseur) {
            throw new Exception("Fournisseur introuvable");
        }

        $id_fournisseur = $fournisseur["id"];

        // 🟢 insertion approvisionnement
        $stmt = $base->prepare("
            INSERT INTO approvisionnement (date, id_fournisseur, id_users)
            VALUES (:date, :fournisseur, :user)
        ");

        $stmt->execute([
            ":date"=>$date,
            ":fournisseur"=>$id_fournisseur,
            ":user"=>$user
        ]);

        $id_appro = $base->lastInsertId();

        // 🔵 insertion des produits
        for ($i = 0; $i < count($produits); $i++) {

            if (!empty($produits[$i])) {

                // ➕ détails appro
                $stmtD = $base->prepare("
                    INSERT INTO details_appro (id_approvisionnement, id_produits, quantite, prix)
                    VALUES (:appro, :produit, :qte, :prix)
                ");

                $stmtD->execute([
                    ":appro"=>$id_appro,
                    ":produit"=>$produits[$i],
                    ":qte"=>$quantites[$i],
                    ":prix"=>$prix[$i]
                ]);

                // 📦 mise à jour du stock (AJOUT)
                $stmtU = $base->prepare("
                    UPDATE produits 
                    SET quantite = quantite + :qte
                    WHERE id = :produit
                ");

                $stmtU->execute([
                    ":qte"=>$quantites[$i],
                    ":produit"=>$produits[$i]
                ]);
            }
        }

        $base->commit();

        header("location: approvisionnement.php");
        exit();

    } catch (Exception $e) {

        $base->rollBack();
        echo "Erreur : " . $e->getMessage();
    }
}
?>