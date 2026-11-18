<?php
    include "database.php";

    if(isset($_POST['login'])) {
        $usn = $_POST['username'];
        $pass = $_POST['password'];
        $userrole = $_POST['role'];

        addusers($usn, $pass, $userrole);
    }

    function addusers($uname, $pswd, $roles) {
        include "database.php";
        $query = "INSERT INTO users (username, password, role) VALUES ('$uname', '$pswd', '$roles')";

        if($conn->query($query) === TRUE) {
            header("Location: user-management.php");
            exit;
        } else {
            echo "Error: " . $query . "<br>" , $conn->error;
        }
    }
    function getusers() {
        include "database.php";
        $query = "SELECT id, username, role FROM users ORDER BY id ASC";
        $result = $conn->query($query);

        $users = [];
        if($result) {
            while($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        return $users;
    }
?>