<?php
session_start();
include_once("config.php");

if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

$id = $_GET["id"];
$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

if ($role == "admin") {
    // admin voit tout
    $stmt = $base->prepare("SELECT * FROM client WHERE id = :id");
    $stmt->execute([":id"=>$id]);
} else {
    // vendeur → seulement ses clients
    $stmt = $base->prepare("SELECT * FROM client 
        WHERE id = :id AND id_users = :user
    ");
    $stmt->execute([
        ":id"=>$id,
        ":user"=>$id_user
    ]);
}

$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    echo "Accès refusé ❌";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/voir_clients.css">
</head>
<body>
    <a href="clients_admin.php">⬅ Retour</a>
       <div class="container">

         <h2>Détails du client</h2>
    <p><strong>Prenom :</strong> <?php echo $client["prenom"]; ?></p>
    <p><strong>Nom :</strong> <?php echo $client["nom"]; ?></p>
    <p><strong>Email :</strong> <?php echo $client["email"]; ?></p>
    <p><strong>Téléphone :</strong> <?php echo $client["tel"]; ?></p>

       </div>
</body>
</html>