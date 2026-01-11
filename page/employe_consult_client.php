<!DOCTYPE html>
<html lang="fr-FR">
<head>
	<meta charset="UTF-8">
	<meta name ="viewport" content="width=device-width, initial-scale-1.0">
	<meta name="description" content="Site de l'agence Linkretz">
	<link rel="stylesheet" href="../css/style.css">
	<title>Site de l'agence Linkretz - Liste des commerciaux</title>
</head>
<body>
<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/header.html'; ?>
	<?php include "../include/menu_client.html"; ?>
	<section class="bleu">
		<h2>Commerciaux à contacter</h2>
		<div class="sec">
			<p>
            <table><tr><td>nom</td><td>prenom</td><td>telephone</td></tr>
            <?php
                    include "..\include\connexion_bd.php"; //exe requette on prend le resultat
                    try {
                        $lesEnregs=$bdd->query("SELECT nom, prenom, telephone FROM employe JOIN fonction on fonction.id=idfonction WHERE libelle = 'Commercial'");
                    }catch (PDOException $e){
                        die("Err BDSelect : erreur de lecture table tour-operateur dans tour_operateur_consult.php<br>Message d'erreur :". $e->getMessage());
                    }
                    //on teste si le select a retourné des enregistrements
                    if ($lesEnregs->rowCount()==0){
                        echo ("Aucun tour-operateur n'a ete enregistré ");
                    }else{
                        //on lit le tab retourne et pour chaque enregistrement , on affiche le nom et la description 
                        foreach ($lesEnregs as $enreg){
                            echo "<tr><td>$enreg->nom</td><td>$enreg->prenom</td><td>$enreg->telephone</td><tr>";
                        }
                    }
                ?>
                </table>
			</p>
		</div>
	</section>
	<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/footer.html'; ?>
</body>
</html>