<?php
// TODO: démarrer la session
session_start();

// TODO: créer un tableau de produits (id, nom, prix)
$tab_multi = [
    ['id' => '1''nom' => 'tomate','prix' => '2.00' ],
    ['id' => '2' 'nom' => 'papier toilette','prix' => '8.00' ],
    ['id' => '3''nom' => 'balai','prix' => '10.00' ],

];

// TODO: initialiser le panier en session si nécessaire
if(!isset($_SESSION['panier'])){
    $_SESSION['panier']= [];
}
// TODO: vérifier si un produit est envoyé en GET (?id=)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

// TODO: vérifier que le produit existe
    if (isset($produits[$id])) {
// TODO: ajouter le produit au panier
        if (!isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id] = 1;
        } else {
            $_SESSION['panier'][$id]++;
        }}}
// TODO: récupérer le cookie "nom" si existant
$nom = $_COOKIE['nom'];
echo "Bonjour" $nom

 

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Mini Boutique</h1>

    <!-- TODO: afficher "Bonjour NOM" si cookie existe -->

    <div class="produits">

        <!--
        TODO: parcourir le tableau des produits avec une boucle
        Pour chaque produit afficher :
        - nom
        - prix
        - lien "Ajouter" avec ?id=
        -->

    







        <div class="produit">
            <h3>Nom du produit</h3>
            <p>Prix €</p>
            <a href="#">Ajouter</a>
        </div>

    </div>

    <p style="text-align:center;">
        <a href="panier.php">Voir le panier</a>
    </p>

</div>

</body>
</html>