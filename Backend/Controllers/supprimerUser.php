<?php
    require_once('../Controllers/UserController.php');
    require_once('../Models/UserCommands.php');

    $userCtr = new UserController();
    $user = new UserCommands();

    $userCtr -> deleteUser($_GET['idUser']);

    header('Location:../Views/list-user.php');
?>