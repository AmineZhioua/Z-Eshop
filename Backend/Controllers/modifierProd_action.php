<?php
    require_once('../Models/Produit.php');
    require_once('../Controllers/ProduitController.php');

    $produitCtr = new ProduitController();
    $produit = new Produit();

    $produit->setId($_POST['id']);
    $produit->setNom($_POST['nom']);
    $produit->setImg($_POST['image']);
    $produit->setCategorie($_POST['categorie']);
    $produit->setPrix($_POST['prix']);
    $produit->setQuantite($_POST['quantite']);
    $produit->setDesc($_POST['description']);
    
    $produitCtr->updateProduit($produit);
    
    header('Location:../Views/list-produit.php');
?>