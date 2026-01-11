<?php 
	if (count($_POST) > 0){
		extract($_POST);
		$msg="";
		if (empty($msg) == false) {
			$msg = "Les valeurs saisies sont incomplètes.<br>" .$msg;
		} else {
			try {
				include $_SERVER['DOCUMENT_ROOT'] . '/include/connexion_bd.php';
				$req = $bdd->prepare("SELECT mot_de_passe, code_profil, nom, prenom, libelle FROM employe join fonction on fonction.id=idfonction WHERE compte = :par_ident");
				$req->bindValue(':par_ident', $identifiant, PDO::PARAM_STR);
				$req->execute();
				$enreg = $req->fetch();
				if ($enreg == false) {
					$msg = "Identifiant et/ou mot de passe incorrect(s)";
				} else {
					$hash = $enreg->mot_de_passe;
					$code_profil = $enreg->code_profil;
					if (password_verify($motdepasse, $hash) == true) {

						// on demarre la session

						session_start() ;

						// creation variable session de l'utilisateur 
						$_SESSION['profil_util'] = $code_profil;
						$_SESSION['prenom_nom'] = $enreg->prenom . ' ' . $enreg->nom;
						$_SESSION['fonction'] = $enreg->libelle;


						
						if ($code_profil == 'A') {
							header('Location: /page/admin/panel_admin.php');
						} else {
							if ($code_profil == 'E') {
								header('Location: /page/admin/panel_employe.php');
							}
						}
					} else{
						$msg = "Identifiant et/ou mot de passe incorrect(s)";
					}
				}
			} catch (PDOExeption $e) {
				$msg = "Erreur grave" . $e->getMessage();
			}
		}
	}
	?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <meta name ="viewport" content="width=device-width, initial-scale-1.0">
    <meta name="description" content="Site de l'agence Linkretz">
    <link rel="stylesheet" href="/page/style_form.css">
    <title>Site de l'agence Linkretz - Liste des tour-opérateurs</title>
</head>
<?php 
    include $_SERVER['DOCUMENT_ROOT'].'/include/header.html';
?>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/menu_client.html'; ?>
    <div style="text-align: center;">
    <h1> <label for="pays">Connexion</label></h1></div>
    <div id="container">
<form action="connexion.php" method="post">
        <label for="identifiant">Identifiant</label>
        <input type="text" name="identifiant" id="identifiant" requiered autofocus/>
        <label for="motdepasse">Mot de passe</label>
        <input type="password" name="motdepasse" id="motdepasse" requiered autofocus/>
        <input type="submit" name="valider" id="valider" value="Se connecter"/>
    </form>
	<?php if (isset($msg)) echo $msg; ?>
</div>
    <?php 
    include $_SERVER['DOCUMENT_ROOT'].'/include/footer.html';
    ?>
</body>
</html>
