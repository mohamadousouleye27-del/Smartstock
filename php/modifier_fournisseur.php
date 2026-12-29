<?php
include_once("config.php");

$id = $_GET["id"];

$stmt = $base->prepare("SELECT * FROM fournisseur WHERE id = :id");
$stmt->execute([":id"=>$id]);
$f = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];

    $update = $base->prepare("
    UPDATE fournisseur 
    SET nom = :nom, email = :email, tel = :tel 
    WHERE id = :id
    ");

    $update->execute([
        ":nom"=>$nom,
        ":email"=>$email,
        ":tel"=>$tel,
        ":id"=>$id
    ]);

    header("location: fournisseurs.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/modifier_founisseur.css">
</head>
<body>
    <div class="form-container">
<form method="post">
        <br>
    <h2>Modifier Fournisseur</h2>
    <hr>
    <div class="form-group">
        <input type="text" name="nom" value="<?php echo $f["nom"]; ?>">
    </div>
    <br>
    <div class="form-group">
        <input type="email" name="email" value="<?php echo $f["email"]; ?>">
    </div>
    <br>
    <div class="form-group">
        <input type="text" name="tel" value="<?php echo $f["tel"]; ?>">
    </div>
    <br><br>
    <button type="submit" class="btn primary">Modifier</button>
</form>
    </div>
</body>
</html>