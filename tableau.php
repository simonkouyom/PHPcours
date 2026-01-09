<?php
$produits = [
    ["id"=>1, "nom" => "Riz local",        "prix" => 500,  "quantite" => 20],
    ["id"=>2, "nom" => "Huile végétale",   "prix" => 1200, "quantite" => 15],
    ["id"=>3, "nom" => "Sucre",            "prix" => 600,  "quantite" => 30],
    ["id"=>4, "nom" => "Lait en poudre",   "prix" => 1500, "quantite" => 10],
    ["id"=>5, "nom" => "Farine de maïs",   "prix" => 400,  "quantite" => 25],
    ["id"=>6, "nom" => "Sel",              "prix" => 200,  "quantite" => 50],
    ["id"=>7, "nom" => "Pâtes alimentaires","prix" => 700, "quantite" => 18],
    ["id"=>8, "nom" => "Tomates en boîte", "prix" => 800,  "quantite" => 22],
    ["id"=>9, "nom" => "Café",             "prix" => 1000, "quantite" => 12],
    ["id"=>10, "nom" => "Thé",              "prix" => 500,  "quantite" => 40]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            border-collapse: collapse;
            width: 90%;
            border: 2px solid;
        }
        th, tr, td{
            border: 1px solid;
            font-size: medium;
        }
    </style>
</head>
<body>
    <h1>liste des produits du magasin</h1>
    <table>
        <tr>
            <th>Identifiant</th>
            <th>Nom du Produit</th>
            <th>Prix (FCFA)</th>
            <th>Quantité Disponible</th>
        </tr>

        <?php foreach ($produits as $produit) { ?>
            <tr>
                <td><?= $produit["id"]; ?></td>
                <td><?= $produit["nom"]; ?></td>
                <td><?= $produit["prix"]; ?></td>
                <td><?= $produit["quantite"]; ?></td>
            </tr>
        <?php } ?>
    </table>
    
</body>
</html>