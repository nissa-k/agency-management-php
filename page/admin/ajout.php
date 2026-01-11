<?php include $_SERVER['DOCUMENT_ROOT' ] . '/include/sec_admin.php'; ?>
<?php

$msg = "";
?>
<form action ="ajout.php" method="post"></form>
<?php

if (count($_POST) == 0) {
    $msg="Le tableau est vide";
}   else {
        extract($_POST);
        if (isset($nom)== false || empty(trim($nom))==True){
            $msg =$msg . "le nom est obligatoire<br>";
        }
        if (isset($prenom)== false || empty(trim($prenom))==True){
            $msg =$msg . "le prenom est obligatoire<br>";
        }
        if (isset($teleph)== false || empty(trim($teleph))==True){
            $msg =$msg . "le telephone est obligatoire<br>";
        }

        //mettre en minuscule 
        $nom_min = strtolower($nom);
        $prenom_min = strtolower($prenom);
        $compte = $nom_min . substr($prenom_min, 0, 1);
        $annee = date("Y");
        $mot_de_passe_en_clair = substr($nom_min,0,2).$annee.substr($prenom_min,0,2); 

        $hash_mot_de_passe = password_hash($mot_de_passe_en_clair, PASSWORD_BCRYPT);
        
        if (empty($msg)== false){
            $msg = " l'employe n a pas ete enregistre car les valeurs saisies sont incompletes.<br>".$msg;
        }else{
            try {
                include $_SERVER['DOCUMENT_ROOT'] . '/include/connexion_bd.php';
                $req = $bdd->prepare("INSERT INTO employe VALUES (0 , :nom, :prenom, :id_fonction, :teleph, :compte, :mdp, :code_profil)");
    
                $req->bindValue(':nom', $nom);
                $req->bindValue(':prenom', $prenom);
                $req->bindValue(':id_fonction', $fonction);
                $req->bindValue(':teleph', $teleph);
                $req->bindValue(':compte', $compte);
                $req->bindValue(':mdp', $hash_mot_de_passe);
                $req->bindValue(':code_profil', $rencontre);
                $req->execute();
    
                $msg = "Les caracteristiques de l'employe ont bien ete enregistrees";
                $nom="";
                $prenom="";
                $teleph="";
                $fonction=0;
                $rencontre='E';
                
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
    <h2>Ajout d'un employé</h2>
	<div id="container">
<form action="employe_ajout_insert.php" method="post">

        <label for="nom">Nom: </label>
        <input type="text" name="nom" id="nom" value="<?php if (isset($nom)) echo $nom; ?>" requiered autofocus/>
        <label for="prenom">Prenom: </label>
        <input type="text" name="prenom" id="prenom" value="<?php if (isset($prenom)) echo $prenom; ?>" required /><br>
        <label for="tel">Téléphone: </label>
        <input type="tel" name="teleph" id="teleph" value="<?php if (isset($teleph)) echo $teleph; ?>" required />
        <br><br>
     
<?php /*<div class="form_group">
        <label for="fonction">Fonction de l'employe </label>
        <select name="fonction" id="f">
            <option value="resp" selected>Responsable de l'agence </option>
            <option value="compt" >Comptable </option>
            <option value="com" >Commercial </option>
        </select>
</div>*/ ?>

<div class="form-group">
<label for="fonction">Fonction de l'employe</label>
<select name="fonction" id="fonction">
        <?php 
        if (isset($fonction)&& $fonction == 0){
                echo "<option selected value='0'> Veuillez selectionner une fonction</option>";
        }else {
                echo"<option value='0'> Veuillez selectionner une fonction</option>";
        }
        ?>

<?php include __DIR__ . "/include/connexion_bd.php";
try {
	$lesEnregs = $bdd->query("SELECT libelle, id from fonction ");
} catch (PDOException $e) {
	// erreur grave : le script est arrete avec l'instruction die
	die("Erreur de lecture des fonctions : " . $e->getMessage());
}
if ($lesEnregs->rowCount() > 0) {
	// Oui. Pour chaque enregistrement du tableau $lesEnregs, on cree
	// une option (=une ligne) dans la liste deroulante pour laquelle
	// le libelle de la fonction est affiche et l'id est place dans l'attribut value
	foreach ($lesEnregs as $enreg) {
                if (isset($fonction)&& $fonction == $enreg->id){
                        echo "<option selected value='$enreg->id'>$enreg->libelle</option>";
                }else {
                        echo "<option value='$enreg->id'>$enreg->libelle</option>";
                }
	}
}
?>
</select>
</div>
        <br>
<div class="form-group">
        <label for="contact">Profil</label>
        <?php
        if (isset($rencontre)) {
                if ($rencontre == 'E') {
                        echo "<input type='radio' checked name ='rencontre' id='rencE'> Employe (non-admin)";
                }else{
                        echo "<input type='radio'  name ='rencontre' id='rencE'> Employe (non-admin)";
                }
                if ($rencontre == 'A') {
                        echo "<input type='radio' checked name ='rencontre' id='rencA'>Admin";
                }else{
                        echo "<input type='radio'  name ='rencontre' id='rencA'> Admin";
                }
        }else{
                echo "<input type='radio' checked name ='rencontre' id='rencE' value='E' > Employe (non-admin)";
                echo "<input type='radio'  name ='rencontre' id='rencA' value='A' >Admin";
        }
        ?>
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