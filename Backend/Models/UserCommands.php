<?php 
    class UserCommands {
        private $idUser;
        private $nom;
        private $address;
        private $city;
        private $country;
        private $zip;
        private $mobile;
        private $email;

        public function __construct($n="", $add="", $c="", $country="", $z="", $m="", $e="") {
            $this->nom = $n;
            $this->address = $add;
            $this->city = $c;
            $this->country = $country;
            $this->zip = $z;
            $this->mobile = $m;
            $this->email = $e;
        }


        // Getter & Setter for idUser
        public function getId() {
            return $this->idUser;
        }

        public function setId($id) {
            $this->idUser = $id;
        }


        // Getter & Setter for Nom
        public function getNom() {
            return $this->nom;
        }

        public function setNom($n) {
            $this->nom = $n;
        }

        // Getter & Setter for Address
        public function getAddress() {
            return $this->address;
        }

        public function setAddress($a) {
            $this->address = $a;
        }


        // Getter & Setter for City
        public function getCity() {
            return $this->city;
        }

        public function setCity($c) {
            $this->city = $c;
        }


        // Getter & Setter for Country
        public function getCountry() {
            return $this->country;
        }

        public function setCountry($country) {
            $this->country = $country;
        }


        // Getter & Setter for Zip
        public function getZip() {
            return $this->zip;
        }

        public function setZip($z) {
            $this->zip = $z;
        }


        // Getter & Setter for Mobile
        public function getMobile() {
            return $this->mobile;
        }

        public function setMobile($m) {
            $this->mobile = $m;
        }


        // Getter & Setter Email
        public function getEmail() {
            return $this->email;
        }

        public function setEmail($e) {
            $this->email = $e;
        }
    } 
?>