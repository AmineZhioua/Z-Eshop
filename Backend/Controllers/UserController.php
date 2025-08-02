<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Models/UserCommands.php');

    class UserController extends connexion {
        function  __construct() {
            parent::__construct();
        }

        // FUNCTION TO ADD USERS TO THE DATABASE
        function addUser(UserCommands $u) {
            $query = "INSERT INTO shopping.users(Nom, Addresse, City, Country, ZipCode, Mobile, Email)VALUES(?, ?, ?, ?, ?, ?, ?)";
            $result = $this->pdo->prepare($query);
            $array = array($u->getNom(), $u->getAddress(), $u->getCity(), $u->getCountry(), $u->getZip(), $u->getMobile(), 
            $u->getEmail());
            return $result->execute($array);
        }

        // FUNCTION TO DISPLAY ALL USERS IN DATABASE TO BOTH SIDES
        function listeUsers() {
            $query = "SELECT * FROM shopping.users";
            $result = $this->pdo->prepare($query);
            $result->execute();
            return $result;
        }

        // FUNCTION TO UPDATE USER INFORMATION IN DATABASE AND BOTH SIDES
        public function updateUser(UserCommands $us) {
            $query = "UPDATE shopping.users SET Nom=?, Addresse=?, City=?, Country=?, ZipCode=?, Mobile=?, Email=? WHERE idUser=?";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute(array($us->getNom(), $us->getAddress(), $us->getCity(), $us->getCountry(), $us->getZip(), 
            $us->getMobile(), $us->getEmail(), $us->getId()));
        }

        // FUNCTION TO DELETE USER FROM DATABASE AND BOTH SIDES
        function deleteUser($id) {
            $query = "DELETE FROM shopping.users where idUser=?";
            $result = $this->pdo->prepare($query);
            return $result->execute(array($id));
        }

        // FUNCTION TO GET USER INFORMATION
        function getUser($id){
            $query = "SELECT * FROM shopping.users WHERE idUser = ? ";
            $result = $this->pdo->prepare($query);
            $result->execute(array($id));
            $array= $result->fetch();
            return $array;
        }
    }
?>