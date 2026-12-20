<?php
require_once 'DbConnection.php';

class  Signup extends DbConnection {
    protected function checkUserExists ($username, $email) {
        $conn = $this -> connect();
        $stmt = $conn->prepare ("SELECT id FROM userstable WHERE username = ? OR email = ?");
        $stmt->bind_param ("ss", $username, $email);
        $stmt-> execute();
        $result = $stmt->get_result();
        $stmt->close();
      
        return $result->num_rows > 0;
    }

    protected function setUser ($username, $email, $passwordHash, $roleId) {
        $conn= $this->connect();
        $stmt = $conn->prepare("INSERT INTO userstable (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $username, $email, $passwordHash, $roleId);
        
        $success = $stmt->execute(); 
        $stmt->close();
        $conn->close();

        return $success;
    }



}