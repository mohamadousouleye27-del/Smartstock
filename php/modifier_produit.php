<?php
session_start();
include_once("config.php");

// sécurité
if (!isset($_SESSION["role"])) {
    header("location: connection.php");
    exit();
}

$id = $_GET["id"] ?? null;

$stmt = $base->prepare("SELECT * FROM produits WHERE id = :id");
$stmt->execute([":id"=>$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    echo "Produit introuvable";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier produit</title>
    <link rel="stylesheet" href="../css/modifier_produit.css">
</head>
<body>
<div class="form-container">
    
<form action="update_produit.php" method="post" enctype="multipart/form-data">
<br>
<h2>Modifier Produit</h2>
<br>
<div class="form-group">
    <input type="hidden" name="id" value="<?php echo $p["id"]; ?>">
</div>
<br>

<?php if (!empty($p["image"])) { ?>
    <div class="image-actuelle">
        <img src="../images/<?php echo $p["image"]; ?>" alt="<?php echo $p["nom"]; ?>" class="apercu-image">
    </div>
<?php } ?>

<div class="form-group">
    <input type="text" name="nom" value="<?php echo $p["nom"]; ?>" required>
</div>
<br>
<div class="form-group">
<input type="number" name="prix" value="<?php echo $p["prix"]; ?>" required>
</div>
<br>
<div class="form-group">
    <input type="number" name="quantite" value="<?php echo $p["quantite"]; ?>" required>
</div>
<br>
<div class="form-group">
    <input type="file" name="image" accept="image/*">
</div>
<br>

<button type="submit" class="btn primary">Modifier</button>

</form>

</div>
</body>
</html>