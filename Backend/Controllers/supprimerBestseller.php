<?php
    require_once('../Models/Bestseller.php');
    require_once('BestsellerController.php');

    $bestCtr = new BestsellerController();
    $bestCtr -> deleteBestseller($_GET['id']);
    
    header('Location:../Views/list-bestseller.php');
?>