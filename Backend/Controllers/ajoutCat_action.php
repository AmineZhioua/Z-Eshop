<?php 
    require_once('../Models/Categorie.php');
    require_once('CategorieController.php');

    $nom = $_POST['nom'];
    $desc = $_POST['description'];

    $categorie = new Categorie($nom, $desc);
    $categorieCtr = new CategorieController();
    
    $categorieCtr->addCategorie($categorie);
    header('Location:../Views/list-categorie.php');
?>