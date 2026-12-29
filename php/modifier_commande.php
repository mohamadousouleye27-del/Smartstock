<?php
session_start();
include_once("config.php");

$id = $_GET["id"];
$id_user = $_SESSION["id"];
$role = $_SESSION["role"];

// 🔐 sécurité
if ($role == "admin") {
    $stmt = $base->prepare("SELECT * FROM commande WHERE id = :id");
    $stmt->execute([":id"=>$id]);
} else {
    $stmt = $base->prepare("SELECT * FROM commande 
        WHERE id = :id AND id_users = :user
    ");
    $stmt->execute([
        ":id"=>$id,
        ":user"=>$id_user
    ]);
}

$commande = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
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
    <link rel="stylesheet" href="../css/modifier_commande.css">
</head>
<body>
    <div class="form-container">
        <form action="update_commande.php" method="post">
        <br>
        <h2>Modifier commande</h2>
        <br>
        <div class="form-group">
            <input type="hidden" name="id" value="<?php echo $commande["id"]; ?>">
        </div>
        <div class="form-group">
            <input type="datetime-local" name="date" value="<?php echo date('Y-m-d\TH:i:s', strtotime($commande["date"])); ?>">
        </div>
        <div class="form-group">
            <input type="number" name="total" value="<?php echo $commande["total"]; ?>">
        </div>
        <br>
        <div class="form-group">
            <select name="etat">
        <option value="en_cours" <?php if($commande["etat"]=="en_cours") echo "selected"; ?>>En cours</option>
        <option value="cloture" <?php if($commande["etat"]=="cloture") echo "selected"; ?>>Clôturé</option>
        <option value="annule" <?php if($commande["etat"]=="annule") echo "selected"; ?>>Annulé</option>
            </select>
        </div>
        <br><br>
    <button type="submit" class="btn primary">Modifier</button>
</form>
    </div>
</body>
</html>