<?php

include_once("config.php");

// récupérer produits
$listeProduits = $base->query("SELECT id, nom FROM produits ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/ajouter_appro.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     
</head>
<body>

<div class="form-container">

<form action="traite_appro.php" method="post">

    <h1>Ajouter Approvisionnement</h1>
    <hr>
    <p class="desc"><i class="fa-solid fa-box-open"></i> SMARTSTOCK</p>

    <div class="form-group">
        <input type="date" name="date" required>
    </div>

    <div class="form-group">
        <input type="email" name="email_fournisseur" placeholder="Email fournisseur" required>
    </div>

    <!-- PRODUITS -->
    <div id="produits">

        <div class="ligne">

            <select name="produit[]" required>
                <option value="">-- Choisir produit --</option>
                <?php foreach($listeProduits as $p){ ?>
                    <option value="<?= $p["id"] ?>">
                        <?= $p["nom"] ?>
                    </option>
                <?php } ?>
            </select>

            <input type="number" name="quantite[]" placeholder="Quantité" required>

            <input type="number" name="prix[]" placeholder="Prix achat" required>

            <button type="button" class="btn-delete" onclick="supprimer(this)">❌</button>

        </div>

    </div>

    <!-- BOUTON AJOUT -->
    <button type="button" class="btn-add" onclick="ajouter()">➕ Ajouter produit</button>

    <button type="submit" class="btn primary">Valider</button>

</form>

</div>





<script>

// injecter les produits depuis PHP
let produits = <?php echo json_encode($listeProduits); ?>;

// générer options
function getOptions(){
    let options = '<option value="">-- Choisir produit --</option>';

    produits.forEach(p => {
        options += `<option value="${p.id}">${p.nom}</option>`;
    });

    return options;
}

// ajouter ligne
function ajouter(){

    let div = document.createElement("div");
    div.classList.add("ligne");

    div.innerHTML = `
        <select name="produit[]" required>
            ${getOptions()}
        </select>

        <input type="number" name="quantite[]" placeholder="Quantité" required>

        <input type="number" name="prix[]" placeholder="Prix achat" required>

        <button type="button" class="btn-delete" onclick="supprimer(this)">❌</button>
    `;

    document.getElementById("produits").appendChild(div);
}

// supprimer ligne
function supprimer(btn){
    btn.parentElement.remove();
}

</script>

</body>
</html>