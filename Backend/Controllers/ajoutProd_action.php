<?php 
    require_once('../Models/Produit.php');
    require_once('ProduitController.php');
    
    $nom = $_POST['nom'];
    $img = $_POST['image'];
    $categorie = $_POST['categorie'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $desc = $_POST['description'];

    $produit = new Produit($nom, $img, $categorie, $prix, $quantite, $desc);
    $produitCtr = new ProduitController();

    $produitCtr->addProduit($produit);
    
    header('Location:../Views/list-produit.php');
?>