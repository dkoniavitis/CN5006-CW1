<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content= "width=device-width, initial scale 1.0">
    <title>Σύνδεση Χρήστη - Δημοτική Βιβλιοθήκη</title>
</head>
<body>

    <h2> Login Form </h2>

    <?php if (isset($_GET['signup']) && $_GET['signup'] === 'success'): ?>
        <p style="color: green; ">Η εγγραφή σας έγινε με επιτυχία! Μπορείτε τώρα να συνδεθείτε.</p>
    <?php endif; ?>
    
    <?php if (isset ($_GET['error'])): ?>
        <pstyle="color: red;><?php echo htmlspecialchars ($_GET['error']); ?> </p>
    <?php endif; ?>

    <form action="LoginController.php" method="POST">
            <label for="username"> Username or Email: </label> <br>
            <input type="text" id="username" name="username"  required><br><br>
      
       
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password"  required> <br><br>
       
            <button type = "submit"> Login </button>
    </form>

    <p> Δεν έχετε λογαριασμό; <a href ="SignupView.php"> Εγγραφείτε εδώ </a> </p>

    
</body>
</html>