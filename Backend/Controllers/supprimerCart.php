<?php
    require_once('../Controllers/CartController.php');
    require_once('../Models/Cart.php');

    $cartCtr = new CartController();
    $cart = new Cart();

    $cartCtr -> deleteCart($_GET['id']);

    header('Location:../Views/list-cart.php');
?>