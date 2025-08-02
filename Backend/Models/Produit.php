<?php
    class Produit {
        public $idProduit;
        public $nom;
        public $img;
        public $categorie;
        public $prix;
        public $quantite;
        public $desc;

        public function __construct($n="", $i="", $c="", $p="", $q="", $d="") {
            $this->nom = $n;
            $this->img = $i;
            $this->categorie = $c;
            $this->prix = $p;
            $this->quantite = $q;
            $this->desc = $d;
        }


        // Getter & Setter for IdProduit
        public function getId() {
            return $this->idProduit;
        }

        public function setId($id) {
            $this->idProduit = $id;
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

        public function setImg($img) {
            $this->img = $img;
        }


        // Getter & Setter for Categorie
        public function getCategorie() {
            return $this->categorie;
        }

        public function setCategorie($c) {
            $this->categorie = $c;
        }


        // Getter & Setter for Prix
        public function getPrix() {
            return $this->prix;
        }

        public function setPrix($p) {
            $this->prix = $p;
        }


        // Getter & Setter for Quantite
        public function getQuantite() {
            return $this->quantite;
        }

        public function setQuantite($q) {
            $this->quantite = $q;
        }


        // Getter & Setter for Description
        public function getDesc() {
            return $this->desc;
        }

        public function setDesc($d) {
            $this->desc = $d;
        }

        public function increaseQuantity($amount = 1) {
            $this->quantite += $amount;
        }
    }
?>
