<?php include $_SERVER['DOCUMENT_ROOT' ] . '/include/sec_admin.php'; ?>
<?php
$prenom_nom = $_SESSION['prenom_nom'];
$fonction = $_SESSION['fonction'];
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
	<meta charset="UTF-8">
	<meta name ="viewport" content="width=device-width, initial-scale-1.0">
	<meta name="description" content="Site de l'agence Linkretz">
	<link rel="stylesheet" href="/css/style.css">
	<title>Site de l'agence Linkretz - Liste des commerciaux</title>
</head>
<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/header.html';
?>
<body>
	<?php include $_SERVER['DOCUMENT_ROOT'].'/include/menu_client_admin.html'; ?>
	<section class="bleu">
		<h2>Gestion des tour-opérateurs <br>
        <?php echo ("Vous êtes " . $prenom_nom. ", " . $fonction); ?>
        </h2>
        <div style="text-align: center;">
    <a href="tour_ajout.php">
        <input type="button" name="AjoutTour" value="Ajouter un tour operateur" />
    </a>
		</div>
		<div class="sec">
            <p></p>
		<table><tr><td>nom</td><td>specialité</td><td>Modifier</td><td>supprimer</td></tr> 
		<?php
                include  __DIR__ . "/include/connexion_bd.php";
                //exécution de la requête : on récupère le résultat
                try {
                    $lesEnregs=$bdd->query("SELECT nom, libelle, description FROM tour_operateur JOIN specialite on specialite.id = id_specialite ");
                } catch (PDOException $e) {
                    die ("Err BDSelect : erreur de lecture table tour_operateur dans tour_operateur_consult.php<br>Message d'erreur :" .$e->getMessage());
                }
                //on teste si le SELECT a retourné des enregistrements
                if($lesEnregs->rowCount () == 0) {
                    echo ("Aucun tour-opérateur n'a été enregistré");
                } else {
                    //on lit le tableau retourné et pour chaque enregistrement, on affiche le nom et la description
                    foreach ($lesEnregs as $enreg) {
                        echo "<tr><td>$enreg->nom</td><td>$enreg->libelle</td><td><a href='tour_modif.php'>
<input type='button' name='modifTour' value='modifier' />
</a></td><td><a href='tour_supp.php'>
<input type='button' name='suppTour' value='supprimer' />
</a></td><tr>";
                    }
                }
            ?>
			</table>
		</div>
	</section>
	<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/footer.html';
	?>
</body>
</html>