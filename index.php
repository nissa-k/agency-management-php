<!DOCTYPE html>
<html lang="fr-FR">
<head>
	<meta charset="UTF-8">
	<meta name ="viewport" content="width=device-width, initial-scale-1.0">
	<meta name="description" content="Site de l'agence Linkretz">
	<link rel="stylesheet" href="css/style.css">
	<title>Site de l'agence Linkretz - Page d'accueil</title>
</head>
<body>	
<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/header.html'; ?>
	<?php include __DIR__ . "/include/menu_client.html"; ?>
		<section class="accueil">
			<h1>Qui sommes-nous ?</h1>
			<div class = "sec">
				<p>Une agence familiale située à Chantilly, spécialisée dans la vente de séjours conçus par des tour-opérateurs.<br>
				Nous vous proposons également les services suivants :</p>
				<ul>
					<li>la vente de billets d'avion ou de train ;</li>
					<li>la location de voitures, de villas ou d'appartements, </li>
					<li>la réservation de chambres d'hôtel ;</li>
					<li>l'organisation de voyage à la carte.</li>
				</ul>
			</div>
		</section>
		<section class="accueil">
			<h1>Coordonnées</h1>
			<p class="table">
				6, rue du connétable<br>
				Batiment B<br>
				60500 Chantilly<br><br>
				<strong>+33 3 44 58 52 59</strong><br>
				agence@linkretz.com
			</p>
		</section>
		<section class="accueil">
            <h1>Horaires d'ouverture</h1>
            <table><tr><td>Jour</td><td>Matin</td><td>Apres-Midi</td></tr>
            <?php
                    include __DIR__ . "/include/connexion_bd.php"; //exe requette on prend le resultat
                    try {
                        $lesEnregs=$bdd->query("SELECT jour, horaire_matin, horaire_aprem FROM horaire_ouverture");
                    }catch (PDOException $e){
                        die("Err BDSelect : erreur de lecture table tour-operateur dans tour_operateur_consult.php<br>Message d'erreur :". $e->getMessage());
                    }
                    //on teste si le select a retourné des enregistrements
                    if ($lesEnregs->rowCount()==0){
                        echo ("Aucun tour-operateur n'a ete enregistré ");
                    }else{
                        //on lit le tab retourne et pour chaque enregistrement , on affiche le nom et la description 
                        foreach ($lesEnregs as $enreg){
                            echo "<tr><td>$enreg->jour</td><td>$enreg->horaire_matin</td><td>$enreg->horaire_aprem</td><tr>";
                        }
                    }
                ?>
                </table>
        </section>
		<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/footer.html'; ?>
</body>
</html>
