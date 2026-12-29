<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/details_commande.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     
</head>
<body>
<?php
session_start();
include_once("config.php");

$produits = $base->query("SELECT id, nom FROM produits ORDER BY nom ASC");

$listeProduits = $base->query("SELECT id, nom FROM produits")->fetchAll(PDO::FETCH_ASSOC);


?>


<div class="form-container">
<form action="traite_commande.php" method="post">

    <h1>Ajouter commande</h1>
    <hr>
    <input type="date" name="date" required>

    <input type="email" name="client" placeholder="Email client" required>

    <!-- CONTENEUR PRODUITS -->
    <div id="produits">

        <div class="ligne">
    <select name="produit[]" required>
        <option value="">-- Choisir produit --</option>
    <?php foreach($listeProduits as $p) { ?>
        <option value="<?= $p["id"] ?>">
            <?= $p["nom"] ?>
        </option>
    <?php } ?>
    </select>

            <input type="number" name="quantite[]" placeholder="Quantité" required>

            <input type="number" name="prix[]" placeholder="Prix" required>

            <button type="button" class="btn-delete" onclick="supprimer(this)">❌</button>
        </div>

    </div>

    <!-- BOUTON AJOUT -->
    <button type="button" class="btn-add" onclick="ajouter()">➕ Ajouter produit</button>

    <button type="submit">Valider</button>

</form>
</div>





<script>
let produits = <?php echo json_encode($listeProduits); ?>;
</script>


<script>
function getOptions(){

    let options = '<option value="">-- Choisir produit --</option>';

    if(produits && produits.length){
    produits.forEach(p => {
        options += `<option value="${p.id}">${p.nom}</option>`;
    });
}

    return options;
}

function ajouter(){

    let div = document.createElement("div");
    div.classList.add("ligne");

    div.innerHTML = `
        <select name="produit[]" required>
            ${getOptions()}
        </select>

        <input type="number" name="quantite[]" placeholder="Quantité" required>

        <input type="number" name="prix[]" placeholder="Prix" required>

        <button type="button" class="btn-delete" onclick="supprimer(this)">❌</button>
    `;

    document.getElementById("produits").appendChild(div);
}

function supprimer(btn){
    btn.parentElement.remove();
}
</script>
</body>
</html>