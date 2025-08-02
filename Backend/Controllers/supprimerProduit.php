<?php
    require_once('../Controllers/ProduitController.php');
    require_once('../Models/Produit.php');

    $produitCtr = new ProduitController();
    $produit = new Produit();

    $produitCtr -> deleteProduit($_GET['id']);

    header('Location:../Views/list-produit.php');
?>