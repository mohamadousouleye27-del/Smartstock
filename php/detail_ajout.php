<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/ajout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     
</head>
<body>
    <div class="form-container">

        <form action="traite_produits.php" method="post" enctype="multipart/form-data">
        <h1>Ajouter_produits</h1>
        <hr>
        <br>
        <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>
        <br>
        <div class="form-group">
            <input type="text" name="nom" placeholder="Nom du produit">
        </div>
        <div class="form-group">
            <input type="number"  name="prix" placeholder="Prix">
        </div>
        <div class="form-group">
            <input type="number"  name="quantite" placeholder="quantité">
        </div>
        <div class="form-group">
                    <select name="categorie" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php
            include_once("config.php");

            $sql = "SELECT * FROM categorie";
            $stmt = $base->query($sql);

            while ($categorie = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <option value="<?php echo $categorie['id']; ?>">
                    <?php echo $categorie['nom']; ?>
                </option>
                <?php
            }
            ?>
        </select>
        </div>
        <div class="form-group">
            <input type="file" name="image" accept="image/*">
        </div>
        <br>

        <button type="submit" class="btn primary">Ajouter</button>
        <br>
    </form>

    </div>
</body>
</html>