<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Models/Produit.php');

    class ProduitController extends connexion {
        function  __construct() {
            parent::__construct();
        }

        // FUNCTION TO ADD A PRODUIT TO DATABASE
        function addProduit(Produit $p) {
            $query = "INSERT INTO shopping.produit(Nom, Img, Categorie, Prix, Quantite, Descrip)VALUES(?, ?, ?, ?, ?, ?)";
            $result = $this->pdo->prepare($query);
            $array = array($p->getNom(), $p->getImg(), $p->getCategorie(), $p->getPrix(), $p->getQuantite(), $p->getDesc());
            return $result->execute($array);
        }

        // FUNCTION TO DISPLAY ALL PRODUCTS IN DATABASE TO BOTH SIDES
        function listeProduit() {
            $query = "SELECT * FROM shopping.produit";
            $result = $this->pdo->prepare($query);
            $result->execute();
            return $result;
        }

        // FUNCTION TO UPDATE PRODUCT INFORMATION IN DATABASE AND BOTH SIDES
        public function updateProduit(Produit $p) {
            $query = "UPDATE shopping.produit SET Nom=?, Img=?, Categorie=?, Prix=?, Quantite=?, Descrip=? WHERE idProduit=?";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute(array($p->getNom(), $p->getImg(), $p->getCategorie(), $p->getPrix(), $p->getQuantite(), $p->getDesc(), $p->getId()));
        }

        // FUNCTION TO GET PRODUIT INFORMATION
        function getProduit($id){
            $query = "SELECT * FROM shopping.produit WHERE idProduit = ? ";
            $result = $this->pdo->prepare($query);
            $result->execute(array($id));
            $array= $result->fetch();
            return $array;
        }

        // FUNCTION TO DELETE PRODUCT FROM DATABASE AND BOTH SIDES
        function deleteProduit($id) {
            $query = "DELETE FROM shopping.produit where idProduit=?";
            $result = $this->pdo->prepare($query);
            return $result->execute(array($id));
        }

        // FUNCTION TO SEARCH FOR PRODUCT IN THE DATABASE
        function searchProduit($query) {
            $searchQuery = "%" . $query . "%";
            $sql = "SELECT * FROM shopping.produit WHERE Nom LIKE ? OR Categorie LIKE ? OR Descrip LIKE ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(array($searchQuery, $searchQuery, $searchQuery));
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getProductById($productId) {
            $query = "SELECT * FROM shopping.produit WHERE idProduit = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$productId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
?>