<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Models/Admin.php');

    class DataBaseConnection extends connexion {
        function  __construct() {
            parent::__construct();
        }
    }
?>