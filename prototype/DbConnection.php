<?php
class DbConnection {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "librarydb";

    protected function connect() {

        mysqli_report(MYSQLI_REPORT_OFF);

        $conn = new mysqli($this->host, $this->user, $this->password );
        
       if ($conn->connect_error) {
                die("Σφάλμα σύνδεσης στον MySQL Server: " . $conn->connect_error);
        }

        $sqlDb = "CREATE DATABASE IF NOT EXISTS" .$this->dbname . "CHARACTER SET COLLATE utf8mb4_unicode_ci";
        $conn->query($sqlDb); 

        if (!$conn->select_db($this->dbname)) {
            die ("Αδυναμία Σύνδεσης της βάσης δεδομένων:"  . $conn->error);

        }
       
        $this->autoCreateTables($conn);

        return $conn;
    }


    private function autoCreateTables($conn) {
        $sqlRoles = "CREATE TABLE IF NOT EXISTS roles (
            id INT AUTO INCREMENT PRIMARY KEY,
            role_name VARCHAR(50) NOT NULL UNIQUE
            ) ENGINE= InnoDB DEFAULT CHARSET=utf8mb4;";
        $conn->query($sqlRoles) ;

        $checkRoles = $conn->query("SELECT id FROM roles LIMIT 1");
        if ($checkRoles && $checkRoles->num_rows ==0) {
            $conn->query("INSERT INTO roles (id, role_name) VALUES (1, 'Member'), (2,'Librarian');");
        }

        $sqlUsers = "CREATE TABLE IF NOT EXISTS userstable (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR (50) NOT NULL UNIQUE,
            email VARCHAR (100) NOT NULL UNIQUE,
            password VARCHAR (255) NOT NULL,
            role_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
            ) ENGINE = InnoDB DEFAULT CHARSET= utf8mb4";
        $conn->query($sqlUsers);

        $sqlBooks = "CREATE TABLE IF NOT EXISTS bookstable (
            id INT AUTO INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            author VARCHAR (255) NOT NULL,
            category VARCHAR (100) NOT NULL,
            isbn VARCHAR (50) NOT NULL UNIQUE,
            available copies INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
            ) ENGINE = InnoDB DEFAULT CHARSET= utf8mb4";
        $conn->query($sqlBooks);

        $sqlReservations = "CREATE TABLE IF NOT EXISTS reservations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id NOT NULL,
            book_id NOT NULL,
            reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status VARCHAR(20) DEFAULT 'Pending',
            FOREIGN KEY (user_id) REFERENCES userstable(id) ON DELETE CASCADE,
            FOREIGN KEY (book_id) REFERENCES bookstable(id) ON DELETE CASCADE
            ) ENGINE = InnoDB DEFAULT CHARSET= utf8mb4;";
        $conn->query($sqlReservations);

        $sqlLoans = "CREATE TABLE IF NOT EXISTS loans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            book_id INT NOT NULL,
            loan_date DATE NOT NULL,
            return_date DATE NULL,
            status VARCHAR(20) DEFAULT 'Active',
            FOREIGN KEY (user_id) REFERENCES userstable(id) ON DELETE CASCADE,
            FOREIGN KEY (book_id) REFERENCES bookstable(id) ON DELETE CASCADE
            ) ENGINE= InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->query($sqlLoans);
        
        
    }
}
?>





