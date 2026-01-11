<?php include $_SERVER['DOCUMENT_ROOT' ] . '/include/sec_employe.php'; ?>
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
	<title>Site de l'agence Linkretz - Page d'accueil</title>
</head>
<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/header.html';
?>
<body>	
	<?php include $_SERVER['DOCUMENT_ROOT'].'/include/menu_client_employe.html'; ?>
		<section class="accueil">
			<h1>Bienvenue dans l'espace dédié aux employés<br>
			<?php echo ("Vous êtes " . $prenom_nom. ", " . $fonction); ?></h1> 
			</section>
			<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/footer.html';
	?>
</body>
</html>
				 