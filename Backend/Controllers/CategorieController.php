<?php
    include_once('../Database/config.php');
    include_once('../Models/Categorie.php');

    class CategorieController extends connexion {  
        function  __construct() {
            parent::__construct();
        }
        
        // FUNCTION TO ADD A CATEGORIE TO DATABASE AND BOTH SIDES
        function addCategorie(Categorie $c) {
            $query="INSERT INTO shopping.categorie(Nom, Descrip)VALUES(?, ?)";
            $result=$this->pdo->prepare($query);
            $array =array($c->getNom(), $c->getDesc());
            return $result->execute($array);
        }
        
        // FUNCTION TO DISPLAY ALL CATEGORIES IN DATABASE TO BOTH SIDES
        function listeCategorie() {
            $query = "SELECT * FROM shopping.categorie";
            $result=$this->pdo->prepare($query);
            $result->execute();
            return $result;
        }

        // FUNCTION TO UPDATE CATEGORIE INFORMATION IN DATABASE AND BOTH SIDES
        public function updateCategorie(Categorie $c) {
            $query = "UPDATE shopping.categorie SET  Nom=?, Descrip=? WHERE idCategorie=?";
            $stmt= $this->pdo->prepare($query);
            $stmt->execute(array($c->getNom(), $c->getDesc(), $c->getId()));
        }

        // FUNCTION TO GET CATEGORIE ID
        function getCategorie($id){
            $query="SELECT * FROM shopping.categorie WHERE idCategorie = ? ";
            $result = $this->pdo->prepare($query);
            $result->execute(array($id));
            $array= $result->fetch();
            return $array;
        }

        // FUNCTION TO DELETE CATEGORIE FROM DATABASE AND BOTH SIDES
        function deleteCategorie($id) {
            $query = "DELETE FROM shopping.categorie where idCategorie=?";
            $result=$this->pdo->prepare($query);
            return $result->execute(array($id));
        }
    }
?>