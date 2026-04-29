<?php
// TODO: démarrer la session
session_start();
// TODO: vérifier que la requête est en POST
  if (isset($_POST[$id])) {
// TODO: récupérer nom et email avec $_POST
if(isset($_POST["nom","email"])){
    $nom = $_POST ["nom"];
    $email= $_POST["eamil"];
    echo"bonjour" .$nom;
    echo $email
}

// TODO: vérifier que les champs ne sont pas vides
// sinon afficher un message d'erreur
echo($_POST["error"]);
// TODO: récupérer le panier
$panier = $_SESSION['panier'];
}
// TODO: calculer le total

// TODO: se connecter à la base de données avec PDO

// TODO: préparer une requête INSERT
// table: commandes (nom, email, total)
try{
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $nom,
        $email,
        $total

    )
}

// TODO: exécuter la requête
$stmt = $pdo->prepare("SELECT id, total FROM nom WHERE email= ?"),
$stmt->execute([$email]);
$nom = $stmt->fectch();

// TODO: créer un cookie avec le nom du client
setcookie('nom', $nom['id'], time() + 3600);


// TODO: vider le panier

// TODO: afficher un message de confirmation
echo "Comfirmation réussie"
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Commande</h1>

    <p>Message ici</p>

    <p>
        <a href="index.php">Retour à la boutique</a>
    </p>

</div>

</body>
</html>