<?php
    class Categorie {
        private $idCategorie;
        private $nom;
        private $desc;

        public function __construct($n="", $d="") {
            $this->nom = $n;
            $this->desc = $d;
        }

        // Getter For IdCategorie
        public function getId() {
            return $this->idCategorie;
        }

        public function setId($id) {
            $this->idCategorie = $id;
        }

        // Getter & Setter for Nom
        public function getNom() {
        return $this->nom;
        }

        public function setNom($n) {
            $this->nom = $n;
        }

        // Getter & Setter for Desc
        public function getDesc() {
            return $this->desc;
        }

        public function setDesc($d) {
            $this->desc = $d;
        }

        // FUNCTION FOR DELETING CATEGORIE FROM THE DATABASE AND BOTH SIDES

        // public function deleteCategorie($id) {
        //     require_once('../../config.php');
        //     $cnx = new connexion();
        //     $pdo = $cnx -> cnx();
        //     $request = "DELETE FROM store.categorie WHERE idCategorie='$id'";
        //     $pdo -> exec($request);
        // }

        // FUNCTION FOR UPDATING CATEGORIE INFORMATION IN DATABASE AND BOTH SIDES
        
        // public function updateCategorie($id, $nom, $desc) {
        //     require_once('../../config.php');
        //     $cnx = new connexion();
        //     $pdo = $cnx->cnx();
        //     $request = "UPDATE store.categorie SET `Nom`=:nom, `Descrip`=:desc WHERE idCategorie = :idCategorie";
        //     $stmt = $pdo->prepare($request);
        //     $stmt->bindParam(':nom', $nom);
        //     $stmt->bindParam(':desc', $desc);
        //     $stmt->bindParam(':idCategorie', $id);
        //     echo "$this->idCategorie";
        //     $stmt->execute();
        // }
    }
?>