<?php 
    abstract class connexion {
        protected $pdo;
        function __construct() {
            $this->pdo =new PDO('mysql:host=localhost;dbname=shopping','root','');
        }
        function __destruct() {
            $this->pdo=null;
        }
        public function getPdo() {
            return $this->pdo;
        }
    }
?>