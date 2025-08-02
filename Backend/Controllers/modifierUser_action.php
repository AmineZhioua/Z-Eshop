<?php
    require_once('../Models/UserCommands.php');
    require_once('../Controllers/UserController.php');

    $userCtr = new UserController();
    $user = new UserCommands();

    $user->setId($_POST['idUser']);
    $user->setNom($_POST['nom']);
    $user->setAddress($_POST['addresse']);
    $user->setCity($_POST['city']);
    $user->setCountry($_POST['country']);
    $user->setZip($_POST['zip']);
    $user->setMobile($_POST['mobile']);
    $user->setEmail($_POST['email']);
    
    $userCtr->updateUser($user);
    
    header('Location:../Views/list-user.php');
?>