<?php
session_start();
include_once("config.php");

$id = $_GET["id"];
$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

// sécurité
if ($role == "admin") {
    $stmt = $base->prepare("SELECT * FROM client WHERE id = :id");
    $stmt->execute([":id"=>$id]);
} else {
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
    echo "Accès refusé";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link rel="stylesheet" href="../css/modifier_client.css">
</head>
<body>

<div class="form-container">
    <form action="update_client.php" method="post">
    <br>
    <h2>Modifier client</h2>
    <br>
    <div class="form-group">
        <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
    </div>
    <div class="form-group">
        <input type="text" name="prenom" value="<?php echo $client['prenom']; ?>">
    </div>
    <div class="form-group">
        <input type="text" name="nom" value="<?php echo $client['nom']; ?>">
    </div>
    <div class="form-group">
        <input type="email" name="email" value="<?php echo $client['email']; ?>">
    </div>
    <div class="form-group">
        <input type="text" name="tel" value="<?php echo $client['tel']; ?>">
    </div>
    <button type="submit" class="btn primary">Modifier</button>
</form>
</div>
</body>
</html>