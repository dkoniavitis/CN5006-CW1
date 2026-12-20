<?php
require_once 'DbConnection.php';

class Login extends DbConnection {
    protected function getUser($username) {
        
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT * FROM userstable WHERE username = ? OR email = ? ");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();
        $conn->close();

        return $user;
    }
}
?>