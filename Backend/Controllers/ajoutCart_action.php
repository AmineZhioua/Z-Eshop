<?php
    session_start();
    require_once('../Models/Cart.php');
    require_once('../Controllers/CartController.php');
    require_once('../Models/Produit.php');
    require_once('../Controllers/ProduitController.php');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idCart = $_POST['idProduit'];
        $Nom = $_POST['Nom'];
        $Quantite = $_POST['Quantite'];
        $Prix = $_POST['Prix'];
        $Img = $_POST['Img'];

        $cart = new Cart($Nom, $Img, $Prix, $Quantite);
        $cartCtr = new CartController();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $cartCtr->addToCart($cart);
        array_push($_SESSION['cart'], $cart);

        header("Location: ../../cartPage.php");
        exit();
    }

?>
