<?php include $_SERVER['DOCUMENT_ROOT' ] . '/include/sec_admin.php'; ?>
<?php

$msg = "";
?>
<form action ="tour_ajout.php" method="post"></form>
<?php

if (count($_POST) == 0) {
    $msg="Le tableau est vide";
}   else {
        extract($_POST);
        if (isset($num_immat)== false || empty(trim($num_immat))==True){
            $msg =$msg . "l'immatriculation est obligatoire<br>";
        }
        if (isset($nom)== false || empty(trim($nom))==True){
            $msg =$msg . "le nom est obligatoire<br>";
        }
        if (isset($description)== false || empty(trim($description))==True){
            $msg =$msg . "la description est obligatoire<br>";
        }

        //mettre en minuscule 
        $num_immat_min = strtolower($num_immat);
        $nom_min = strtolower($nom);
        
        if (empty($msg)== false){
            $msg = " l'employe n a pas ete enregistre car les valeurs saisies sont incompletes.<br>".$msg;
        }else{
            try {
                include $_SERVER['DOCUMENT_ROOT'] . '/include/connexion_bd.php';
                $req = $bdd->prepare("INSERT INTO tour_operateur VALUES (0, :num_immat, :nom, :description , :id_specialite)");
    
                $req->bindValue(':num_immat', $num_immat);
                $req->bindValue(':nom', $nom);
                $req->bindValue(':description', $description);
				$req->bindValue(':id_specialite', $id_specialite);
                $req->execute();
    
                $msg = "Les caracteristiques de l'employe ont bien ete enregistrees";
				//reinitioalisation des composant graphique
                $num_immat="";
                $nom="";
                $description="";
                $id_specialite=0;
                
            } catch (PDOException $e) {
                $msg = "Les caracteristiques de l'employe n'ont pas ete enregistrees " . $e->getMessage();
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
	<link rel="stylesheet" href="/page/admin/style_form.css">
	<title>Site de l'agence Linkretz - Liste des commerciaux</title>
</head>
<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/header.html';
?>
<body>
	<?php include $_SERVER['DOCUMENT_ROOT'].'/include/menu_client_admin.html'; ?>
	<section class="bleu">
        <form method="POST">
    <h2>Ajout d'un tour operateur</h2>
	<div id="container">
<form method="post">
<?php // les endroits ou remplire ?>
        <label for="num_immat">Numero d'immatriculation: </label>
        <input type="text" name="num_immat" id="num_immat" value="<?php if (isset($num_immat)) echo $num_immat; ?>" requiered autofocus/>
        <label for="nom">Nom: </label>
        <input type="text" name="nom" id="nom" value="<?php if (isset($nom)) echo $nom; ?>" required /><br>
        <label for="description">Description: </label>
        <input type="text" name="description" id="description" value="<?php if (isset($description)) echo $description; ?>" required />
        <br><br>
     

<div class="form-group">
<label for="id_specialite">Specialite</label>
<select name="id_specialite" id="id_specialite">
        <?php 
        if (isset($id_specialite)&& $id_specialite == 0){
                echo "<option selected value='0'> Veuillez selectionner une specialite</option>";
        }else {
                echo"<option value='0'> Veuillez selectionner une specialite</option>";
        }
        ?>

<?php include  __DIR__ . "/include/connexion_bd.php";
try {
	$lesEnregs = $bdd->query("SELECT libelle, id from specialite ");
} catch (PDOException $e) {
	// erreur grave : le script est arrete avec l'instruction die
	die("Erreur de lecture des fonctions : " . $e->getMessage());
}
if ($lesEnregs->rowCount() > 0) {
	// Oui. Pour chaque enregistrement du tableau $lesEnregs, on cree
	// une option (=une ligne) dans la liste deroulante pour laquelle
	// le libelle de la fonction est affiche et l'id est place dans l'attribut value
	foreach ($lesEnregs as $enreg) {
                if (isset($id_specialite)&& $id_specialite == $enreg->id){
                        echo "<option selected value='$enreg->id'>$enreg->libelle</option>";
                }else {
                        echo "<option value='$enreg->id'>$enreg->libelle</option>";
                }
	}
}
?>
</select>
</div>

        <input type="submit" name="valider" id="valider" value="enregistrer"/>
    </form>
    <?php if (isset($msg)) echo $msg; ?>
</body>
        </section>
	<?php 
	include $_SERVER['DOCUMENT_ROOT'].'/include/footer.html';
	?>
</section>
</html>