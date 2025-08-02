<?php
    class Admin {
        private $username;
        private $password;

        public function __construct($us, $pass) {
            $this->username = $us;
            $this->password = $pass;
        }

        // Getter & Setter for Username
        public function getUsername() {
            return $this->username;
        }

        public function setUsername($us) {
            $this->username = $us;
        }


        // Getter & Setter for Password
        public function getPassword() {
            return $this->password;
        }

        public function setPassword($pass) {
            $this->password = $pass;
        }
    }
?>