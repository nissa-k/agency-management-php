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
	<title>Site de l'agence Linkretz - Page d'accueil</title>
</head>
<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/header.html'; ?>
<body>	
	<?php include  __DIR__ . "/include/menu_client_admin.html"; ?>
		<section class="accueil">
		<h1>Bienvenue dans l'espace d'administration<br><br>
		<?php echo ("Vous êtes " . $prenom_nom. ", " . $fonction); ?> </h1>
</section>
		<?php include $_SERVER ['DOCUMENT_ROOT'].'/include/footer.html'; ?>
</body>
</html>