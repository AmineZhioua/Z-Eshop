<?php
    require_once('../Controllers/CategorieController.php');
    require_once('../Models/Categorie.php');
    $categorieCtr=new CategorieController();
    $categorie=new Categorie();

    $categorie->setNom($_POST['nom']);
    $categorie->setDesc($_POST['description']);
    $categorie->setId($_POST['id']);
    $categorieCtr->updateCategorie($categorie);
    
    header('Location:../Views/list-categorie.php');
?>