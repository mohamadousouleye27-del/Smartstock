<?php

include_once("config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = $_POST["date"] . " " . date("H:i:s");
    $email_client = $_POST["client"];
    $user = $_SESSION["id"];

    $produits = $_POST["produit"];
    $quantites = $_POST["quantite"];
    $prix = $_POST["prix"];

    try {

        $base->beginTransaction();

        // 🔍 récupérer id client
        $stmtClient = $base->prepare("SELECT id FROM client WHERE email = :email");
        $stmtClient->execute([":email"=>$email_client]);
        $clientData = $stmtClient->fetch();

        if(!$clientData){
            die("Client introuvable");
        }

        $id_client = $clientData["id"];

        // 🧮 calcul total
        $total = 0;
        for ($i = 0; $i < count($produits); $i++) {
            if (!empty($produits[$i])) {
                $total += $quantites[$i] * $prix[$i];
            }
        }

        // 🟢 commande
        $stmt = $base->prepare("
            INSERT INTO commande (date, id_client, id_users, total, etat)
            VALUES (:date, :client, :user, :total, 'en_cours')
        ");

        $stmt->execute([
            ":date" => $date,
            ":client" => $id_client,
            ":user" => $user,
            ":total" => $total
        ]);

        $id_commande = $base->lastInsertId();

        // 🔵 détails
        for ($i = 0; $i < count($produits); $i++) {

            if (!empty($produits[$i])) {

                // insert détail
                $stmtD = $base->prepare("
                    INSERT INTO details_commande 
                    (id_commande, id_produits, quantite, prix_unitaire)
                    VALUES (:cmd, :prod, :qte, :prix)
                ");

                $stmtD->execute([
                    ":cmd" => $id_commande,
                    ":prod" => $produits[$i],
                    ":qte" => $quantites[$i],
                    ":prix" => $prix[$i]
                ]);

                // mise à jour stock
                $stmtU = $base->prepare("
                    UPDATE produits 
                    SET quantite = quantite - :qte 
                    WHERE id = :prod
                ");

                $stmtU->execute([
                    ":qte" => $quantites[$i],
                    ":prod" => $produits[$i]
                ]);
            }
        }

        $base->commit();

        // 🔁 redirection
        if ($_SESSION["role"] === "admin") { 
            header("location: commandes_admin.php"); 
        } else { 
            header("location: commande_vendeur.php"); 
        }
        exit();

    } catch (Exception $e) {
        $base->rollBack();
        echo $e->getMessage();
    }
}