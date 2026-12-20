<?php
session_start();
require_once 'BookController.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: LoginView.php');
    exit();
}

if ($_SESSION['role_id'] !=2) {
    die ("<h2> Forbidden Action</h2> <p> Δεν έχετε δικαίωμα πρόσβασης σε αυτήν τη σελίδα.</p>");
}


?>


<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inital scale=1.0">
    <title>Dashboard Βιβλιοθηκονόμου - Διαχείριση Βιβλίων</title>
</head>
<body>
    
        <h1>Admin Dashboard - Διαχείριση Βιβλιοπωλείου</h1>
        <hr>
        <h2>Καλώς ήρθες Διαχειριστή: <?php echo htmlspecialchars($_SESSION['username']); ?>! (Βιβλιοθηκονόμος)</h2>

        <nav>
            <ul>
                <li><a href="#">Διαχείριση Βιβλίων (Placeholder) </a></li>
                <li><a href="#">Διαχείριση Κρατήσεων (Placeholder) </a></li>
                <li><a href="#">Διαχείριση Δανεισμών(Placeholder) </a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        
</body>
</html>