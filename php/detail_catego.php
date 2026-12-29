<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/ajout_catego.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <div class="form-container">
<form action="traite_categorie.php" method="post"> 
        <h1>Ajouter_categories</h1>
        <hr>
        <br>
        <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>
        <br>
        <div class="form-group">
            <input type="text" name="categorie"  placeholder="Nom de la catégorie :"required>
        </div>
    <button type="submit" class="btn primary">Ajouter</button>
</form>
    </div>
</body>
</html>