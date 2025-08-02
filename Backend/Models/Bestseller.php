<?php
    class Bestseller {
        private $idBest;
        private $nom;
        private $img;
        private $prix;

        public function __construct($n="", $i="", $p="") {
            $this->nom = $n;
            $this->img = $i;
            $this->prix = $p;
        }

        // Getter & Setter for idBest
        public function getId() {
            return $this->idBest;
        }

        public function setId($id) {
            $this->idBest = $id;
        }


        // Getter & Setter for Nom
        public function getNom() {
            return $this->nom;
        }

        public function setNom($n) {
            $this->nom = $n;
        }

        // Getter & Setter for Image
        public function getImg() {
            return $this->img;
        }

        public function setImg($i) {
            $this->img = $i;
        }


        // Getter & Setter for Prix
        public function getPrix() {
            return $this->prix;
        }

        public function setPrix($p) {
            $this->prix = $p;
        }
    }
?>