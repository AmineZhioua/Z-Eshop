<?php
    include_once(__DIR__ . '/../Database/config.php');
    include_once(__DIR__ . '/../Controllers/DataBaseConnection.php');

    if(isset($_POST['username']) && isset($_POST['password'])) {
        function validate($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        $username = validate($_POST['username']);
        $password = validate($_POST['password']);

        if(empty($username)) {
            header('Location: ../Views/adminLogin.php?error= Username is required');
            exit();
        } else if(empty($password)) {
            header('Location: ../Views/adminLogin.php?error=Password is required');
            exit();
        } else {
            $conn = new DataBaseConnection();
            $pdo = $conn->getPdo();

            $query = "SELECT * FROM store.admins WHERE Username=:username AND Password=:password";
            $stmt = $pdo->prepare($query);
            $stmt->execute(array(':username' => $username, ':password' => $password));

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if($result) {
                header('Location:../Views/list-produit.php');
                exit();
            } else {
                header('Location:../Views/adminLogin.php?error=Invalid username or password');
                exit();
            }
        }
    }
?>
