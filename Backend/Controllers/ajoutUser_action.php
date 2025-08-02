<?php
    require_once('../Models/UserCommands.php');
    require_once('UserController.php');
    
    $nom = $_POST['nom'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $country = $_POST['country'];
    $zip = $_POST['zip'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    $user = new UserCommands($nom, $address, $city, $country, $zip, $mobile, $email);
    $userCtr = new UserController();

    $userCtr->addUser($user);
    
    header('Location:../../home.php');
?>