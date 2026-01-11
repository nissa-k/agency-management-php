<?php
// demarrage de la session
session_start();
// onverifie si la session profil_util existe et si elle contient A
if (isset($_SESSION['profil_util' ]) == false || $_SESSION['profil_util'] != "E") {
    header("Location:/page/connexion.php");
}
?>