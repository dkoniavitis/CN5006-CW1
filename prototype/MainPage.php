<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: LoginView.php');
    exit();
}

if ($_SESSION['role_id'] !=1) {
    die ("<h2> Forbidden Action</h2> <p> Δεν έχετε δικαίωμα πρόσβασης σε αυτήν τη σελίδα.</p>");
}

?>
<!DOCTYPE html>
<html lang = "el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inital scale=1.0">
    <title>Dashboard Μέλους - Δημοτική Βιβλιοθήκη </title>
</head>
<body>
    
    <h2>Welcome, <?php echo htmlspecialchars ($_SESSION['username']); ?>! (Μέλος)</h2>
    
    <nav>
        <ul>
            <li><a href="#"> Κατάλογος Βιβλίων (Placeholder) </a></li>
            <li><a href="#"> Οι Κρατήσεις μου (Placeholder) </a></li>
            <li><a href="#">Οι Δανεισμοί μου( Placeholder) </a></li>
            <li><a href="logout.php"> Logout</a></li>
        </ul>
    <nav>

</body>
</html>