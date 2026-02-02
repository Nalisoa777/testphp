<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!--Menu-->
    <a href="affichage.php">Produit</a>
    <a href="client_affichage.php">Client</a>
    <a href="entre_affichage.php">Entré</a>
    <a href="commande_affichage.php">Commande</a>
    <h1>La liste des produits</h1>
    
<?php
//Connexion à la base des données
 include("connexion_db.php");
 //Ajout du nouveau produit
 if(isset($_POST['ref_produit']) && isset($_POST['nom_produit']) && isset($_POST['qte_produit']) && isset($_POST['prix_produit'])){
    $reference = $_POST['ref_produit'];
    $nom = $_POST['nom_produit'];
    $qte = $_POST['qte_produit'];
    $prix = $_POST['prix_produit'];
    $ajout = $bdd->prepare('INSERT INTO produit(ref_produit,nom_produit,qte_produit,prix_produit) VALUES(?,?,?,?)');
    $ajout->execute(array($reference,$nom,$qte,$prix));
 }
//Affichage 
 $affichage = $bdd->query('SELECT * FROM produit');
 echo '<table border>
            <tr>
                <td>Réference produit</td>
                <td>Nom produit</td>
                <td>Quantité existant</td>
                <td>Prix unitaire</td>
                <td>Modifier</td>
                <td>Supprimer</td>
            </tr>';
            
while($donne = $affichage->fetch()){
    echo'<tr>
            <td>'.$donne['ref_produit'].'</td>
            <td>'.$donne['nom_produit'].'</td>
            <td>'.$donne['qte_produit'].'</td>
            <td>'.$donne['prix_produit'].'</td>
            <td><a href="modifier_produit.php?ref='.$donne['ref_produit'].' ">Modifier</a></td>
            <td><a href="supprimer_produit.php?ref='.$donne['ref_produit'].'">Supprimer</a></td>
         </tr>';
}
    

  echo'</table>';
?>
<h1>AJOUT DU NOUVEAU PRODUIT</h1>
    <form action="affichage.php" method="post">
        <label for="">Réference produit</label>
        <input type="text" name = "ref_produit"><br><br>

        <label for="">Nom du produit</label>
        <input type="text" name = "nom_produit"><br><br>

        <label for="">Quantité du produit</label>
        <input type="number" name = "qte_produit" value = 0 ><br><br>

        <label for="">Prix initaire</label>
        <input type="number" name = "prix_produit"><br><br>

        <button type="submit">Ajouter</button>
    </form>
</body>
</html>