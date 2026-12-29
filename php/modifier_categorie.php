<?php
include_once("config.php");

$id = $_GET["id"];

// récupérer catégorie
$stmt = $base->prepare("SELECT * FROM categorie WHERE id = :id");
$stmt->execute([":id"=>$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

// mise à jour
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];

    $update = $base->prepare("UPDATE categorie SET nom = :nom WHERE id = :id");
    $update->execute([
        ":nom"=>$nom,
        ":id"=>$id
    ]);

    header("location: categories.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/modifier_categorie.css">
</head>
<body>
    <div class="form-container">

<form method="post">

    <h2>Modifier Catégorie</h2>
    <br>
    <div class="form-group">
        <input type="text" name="nom" value="<?php echo $c["nom"]; ?>">
    </div>
    <br><br>
    <button type="submit" class="btn primary">Modifier</button>

</form>

    </div>
</body>
</html>