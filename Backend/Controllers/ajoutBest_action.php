<?php 
    require_once('../Models/Bestseller.php');
    require_once('BestsellerController.php');
    
    $nom = $_POST['nom'];
    $img = $_POST['image'];
    $prix = $_POST['prix'];

    $best = new Bestseller($nom, $img, $prix);
    $bestCtr = new BestsellerController();

    $bestCtr->addBestseller($best);
    
    header('Location:../Views/list-bestseller.php');
?>