<?php
// TODO: démarrer la session
session_start();

// TODO: récupérer le panier depuis la session
$panier = $_SESSION['panier'];

// TODO: créer une variable total = 0
$total = 0;
// TODO: parcourir le panier
foreach ($panier as $produit) {
    // 5. Additionner les prix dans total
    $total += $produit['prix'];
}

// additionner les prix dans total
echo "Total du panier : " . $total . "€";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Votre panier</h1>

    <div class="panier">

        <!-- TODO: vérifier si le panier est vide -->

        <p>Panier vide</p>

        <!--
        SINON :
        - afficher une liste des produits
        - afficher nom + prix
        -->

        <ul>
            <li>Produit - prix €</li>
        </ul>

        <!-- TODO: afficher le total -->

        <p>Total : ... €</p>

        <!-- FORMULAIRE -->
        <form method="POST" action="commande.php">
            <input type="text" name="nom" placeholder="Votre nom">
            <input type="email" name="email" placeholder="Votre email">
            <button type="submit">Commander</button>
        </form>

    </div>

</div>

</body>
</html>