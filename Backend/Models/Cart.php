<?php
    class Cart {
        private $idCart;
        private $nom;
        private $img;
        private $prix;
        private $quantite;
        private $total;

        function __construct($n="", $i="", $p="", $q="") {
            $this->nom = $n;
            $this->img = $i;
            $this->prix = $p;
            $this->quantite = $q;
        }

        // Getter & Setter for IdCart
        function getId() {
            return $this->idCart;
        }
        function setId($id) {
            $this->idCart = $id;
        }


        // Getter & Setter for Nom
        function getNom() {
            return $this->nom;
        }
        function setNom($n) {
            $this->nom = $n;
        }


        // Getter & Setter for Image
        function getImg() {
            return $this->img;
        }
        function setImg($img) {
            $this->img = $img;
        }


        // Getter & Setter for Prix
        function getPrix() {
            return $this->prix;
        }
        function setPrix($p) {
            $this->prix = $p;
        }


        // Getter & Setter for Quantite
        function getQuantite() {
            return $this->quantite;
        }
        function setQuantite($q) {
            $this->quantite = $q;
        }


        // Getter & Setter for Total
        function getTotal() {
            return $this->total;
        }
        function setTotal($t) {
            $this->total = $t;
        }
    }
?>