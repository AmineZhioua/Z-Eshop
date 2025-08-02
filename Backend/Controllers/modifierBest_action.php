<?php
    require_once('../Controllers/BestsellerController.php');
    require_once('../Models/Bestseller.php');

    $bestCtr = new BestsellerController();
    $best = new Bestseller();

    $best->setNom($_POST['nom']);
    $best->setPrix($_POST['prix']);
    $best->setImg($_POST['image']);
    $best->setId($_POST['idBest']);

    $bestCtr->updateBestseller($best);
    
    header('Location:../Views/list-bestseller.php');
?>