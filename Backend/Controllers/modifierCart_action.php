<?php
    require_once('../Controllers/CartController.php');
    require_once('../Models/Cart.php');

    $cartCtr = new CartController();
    $cart = new Cart();

    $cart->setNom($_POST['nom']);
    $cart->setImg($_POST['image']);
    $cart->setPrix($_POST['prix']);
    $cart->setQuantite($_POST['quantite']);
    $cart->setId($_POST['idCart']);

    $cartCtr->updateCart($cart);
    
    header('Location:../Views/list-cart.php');
?>