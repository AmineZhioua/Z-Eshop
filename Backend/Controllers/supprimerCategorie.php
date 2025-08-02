<?php
    require_once('../Models/Categorie.php');
    require_once('CategorieController.php');

    $categorieCtr = new CategorieController();
    $categorieCtr -> deleteCategorie($_GET['id']);
    
    header('Location:../Views/list-categorie.php');
?>