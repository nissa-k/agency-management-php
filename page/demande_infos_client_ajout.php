<?php
// variable qui va contenir un message indiquant si l’enregistrement
// a été réalisé ou non dans la base de données
$msg = "";

if (count($_POST) == 0) {
    // le tableau est vide
    $msg = "Aucune donnée n’a été transmise : le tableau $_POST est vide";
} else {
    // la fonction extract proposée par php permet de simplifier l’écriture du code php.
    // En effet, la fonction extract va créer automatiquement les variables dont les noms
    // sont les index de $_POST et leur affecte la valeur associée.
    // Donc suite à l’appel de la méthode extract($_POST),
    // les variables $nom, $prenom, $email etc. seront créées.
    // $nom contiendra la valeur contenue dans $_POST['nom']
    // $prenom contiendra la valeur contenue dans $_POST['prenom']
    // $email contiendra la valeur contenue dans $_POST['email']
    // etc.
    extract($_POST);

    // connexion à la base de données
    include $_SERVER['DOCUMENT_ROOT'] . '/include/connexion_bd.php';

    // on prépare la requête insert
    //$nom = $_POST['nom'];
    //$prenom = $_POST['prenom'];
    //$email = $_POST['email'];
    //$telephone = $_POST['telephone'];
    try {
        $req = $bdd->prepare("INSERT INTO demande_info VALUES (0 , :nom, :prenom, :email, :teleph, :rencontre, :pays, :besoin)");

        $req->bindValue(':nom', $nom);
        $req->bindValue(':prenom', $prenom);
        $req->bindValue(':email', $email);
        $req->bindValue(':teleph', $teleph);
        $req->bindValue(':rencontre', $rencontre);
        $req->bindValue(':pays', $pays);
        $req->bindValue(':besoin', $besoin);
        $req->execute();
        // Instructions permettant d'ajouter un enregistrement dans la table demande_info.
        // Cet enregistrement contient les valeurs saisies dans le formulaire.

        // on indique dans la variable $msg que tout s’est bien passé
        $msg = "<br>La demande a bien été enregistrée";
    } catch (PDOException $e) {
        $msg = "<br>La demande n’a pas été enregistrée : " . $e->getMessage();
    }
}

// Inclusion de la page de confirmation
include $_SERVER['DOCUMENT_ROOT'] . '/page/demande_infos_client.php';
?>