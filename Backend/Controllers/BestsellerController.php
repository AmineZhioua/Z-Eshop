<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Models/Bestseller.php');

    class BestsellerController extends connexion {
        function  __construct() {
            parent::__construct();
        }

        // FUNCTION TO ADD A BESTSELLER TO DATABASE
        function addBestseller(Bestseller $b) {
            $query = "INSERT INTO shopping.bestseller(Nom, Img, Prix)VALUES(?, ?, ?)";
            $result = $this->pdo->prepare($query);
            $array = array($b->getNom(), $b->getImg(), $b->getPrix());
            return $result->execute($array);
        }

        // FUNCTION TO DISPLAY ALL BESTSELLERS IN DATABASE TO BOTH SIDES
        function listeBestseller() {
            $query = "SELECT * FROM shopping.bestseller";
            $result = $this->pdo->prepare($query);
            $result->execute();
            return $result;
        }

        
        // FUNCTION TO UPDATE BESTSELLER INFORMATION IN DATABASE AND BOTH SIDES
        public function updateBestseller(Bestseller $b) {
            $query = "UPDATE shopping.bestseller SET Nom=?, Img=?, Prix=? WHERE idBest=?";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute(array($b->getNom(), $b->getImg(), $b->getPrix(), $b->getId()));
        }

        // FUNCTION TO GET BESTSELLER INFORMATION
        function getBestseller($id){
            $query="SELECT * FROM shopping.bestseller WHERE idBest = ? ";
            $result = $this->pdo->prepare($query);
            $result->execute(array($id));
            $array= $result->fetch();
            return $array;
        }

        // FUNCTION TO DELETE BESTSELLER FROM DATABASE AND BOTH SIDES
        function deleteBestseller($id) {
            $query = "DELETE FROM shopping.bestseller where idBest=?";
            $result = $this->pdo->prepare($query);
            return $result->execute(array($id));
        }
    }
?>