<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Models/Cart.php');

    class CartController extends connexion {
        function  __construct() {
            parent::__construct();
        }

        // FUNCTION TO ADD ELEMENTS TO THE CART
        function addToCart(Cart $c) {
            $query = "INSERT INTO shopping.cart(Nom, Img, Prix, Quantite)VALUES(?, ?, ?, ?)";
            $result = $this->pdo->prepare($query);
            $array = array($c->getNom(), $c->getImg(), $c->getPrix(), $c->getQuantite());
            return $result->execute($array);
        }

        // FUNCTION TO UPDATE CART INFORMATION IN DATABASE AND BOTH SIDES
        public function updateCart(Cart $c) {
            $query = "UPDATE shopping.cart SET Nom=?, Img=?, Prix=?, Quantite=? WHERE idCart=?";
            $result = $this->pdo->prepare($query);
            return $result->execute(array($c->getNom(), $c->getImg(), $c->getPrix(), $c->getQuantite(), $c->getId()));
        }

        // FUNCTION TO DISPLAY ALL CART IN DATABASE TO BOTH SIDES
        function listeCart() {
            $query = "SELECT * FROM shopping.cart";
            $result = $this->pdo->prepare($query);
            $result->execute();
            return $result;
        }

        // FUNCTION TO DELETE CART FROM DATABASE AND BOTH SIDES
        function deleteCart($id) {
            $query = "DELETE FROM shopping.cart where idCart=?";
            $result = $this->pdo->prepare($query);
            return $result->execute(array($id));
        }

        // FUNCTION TO CALCULATE SUM OF ALL PRICES IN DATABASE
        function calculateTotalPrice() {
            $query = "SELECT SUM(Prix) as total_price FROM shopping.cart";
            $result = $this->pdo->query($query);
            if ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                return $row['total_price'];
            } else {
                return 0;
            }
        }

        // FUNCTION TO GET CART INFORMATION
        function getCart($id){
            $query = "SELECT * FROM shopping.cart WHERE idCart = ? ";
            $result = $this->pdo->prepare($query);
            $result->execute(array($id));
            $array= $result->fetch();
            return $array;
        }
    }
?>