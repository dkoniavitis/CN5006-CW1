<?php
require_once 'DbConnection.php';

class Book extends DbConnection {
    protected function getAllBooks() {
        $sql = "SELECT * FROM bookstable ORDER BY created_at DESC";
        $result = $conn->query($sql);

        $books=[];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $books[] = $row;
            }
        }

        $conn->close();
        return $books;
    }


    protected function setBook ($title, $author, $category, $isbn, $copies) {
        $conn = $this->connect();
        $stmt = $conn->prepare("INSERT INTO bookstable (title, author, category, isbn, available_copies) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $author, $category, $isbn, $copies);

        $success = $stmt->execute();
        $stmt->close();
        $conn->close();

        return $success;
    }
}

?>