<?php include "../include/header.html"; ?>
<?php include "../include/menu_client.html"; ?>
<link rel="stylesheet" href="/page/style_form.css">
<section class="info">
<body>
<div style="text-align: center;">
<h1><label for="title">Demande d'information</label></h1></div>
<br>
<div id="container">
<form action="demande_infos_client_ajout.php" method="post">

        <label for="nom">Nom: </label>
        <input type="text" name="nom" id="nom" requiered autofocus/>
        <label for="prenom">Prenom: </label>
        <input type="text" name="prenom" id="prenom" required /><br>
        <label for="mail">E-mail: </label>
        <input type="mail" name="email" id="email" required /><br>
        <label for="tel">Téléphone: </label>
        <input type="tel" name="teleph" id="teleph" required />
        <br><br>

<div class="form-group">
        <label for="contact"> Est ce que vous nous avez deja contacter ?</label>
        oui <input type="radio" name="rencontre" id="rencOui"  checked value="O"/>
        non <input type="radio" name="rencontre" id="rencNon"  value="N"/>
</div>
        <br>
<div class="form_group">
        <label for="pays">Dans quel pays souhaitez vous voyager ? </label>
        <select name="pays" id="p">
            <option value="DE" >Allemagne </option>
            <option value="CN" >Chine </option>
            <option value="ES" selected>Espagne </option>
            <option value="GR" >Grece </option>
            <option value="IT" >Italie </option>
            <option value="SU" >Suede </option>
            <option value="NE" >Norvege </option>
            <option value="DK" >Danemarque </option>
        </select>
        <br><br>
        <label for="besoins"> Veuillez decrire votre besoins ci-dessous : </label><br>
        <textarea name="besoin" id="remarque" cols="50" rows="3"></textarea>
        <br>

        <input type="submit" name="valider" id="valider" value="envoyer"/>
    </form>
    <?php if (isset($msg)) echo $msg; ?>
</body>
<br><br>
<?php include "../include/footer.html"; ?>
</section>