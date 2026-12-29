<?php
include_once("config.php");

$id = $_GET["id"];

$stmt = $base->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([":id"=>$id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $role = $_POST["role"];

    $update = $base->prepare("
    UPDATE users 
    SET nom = :nom, email = :email, role = :role 
    WHERE id = :id
    ");

    $update->execute([
        ":nom"=>$nom,
        ":email"=>$email,
        ":role"=>$role,
        ":id"=>$id
    ]);

    header("location: utilisateurs.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/modifier_utilisateur.css">
</head>
<body>
    <div class="form-container">
        <form method="post">
        <br>
    <h2>Modifier Utilisateur</h2>
    <hr>
    <br>
    <div class="form-group">
        <input type="text" name="nom" value="<?php echo $u["nom"]; ?>">
    </div>
     <br>
    <div class="form-group">
        <input type="email" name="email" value="<?php echo $u["email"]; ?>">
    </div>
    <br>
    <div class="form-group">
        <select name="role">
        <option value="admin" <?php if($u["role"]=="admin") echo "selected"; ?>>Admin</option>
        <option value="vendeur" <?php if($u["role"]=="vendeur") echo "selected"; ?>>Vendeur</option>
    </select>
    </div>
    <br>

    <button type="submit" class="btn primary">Modifier</button>
</form>
    </div>
</body>
</html>