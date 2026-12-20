<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή Χρήστη - Δημοτική Βιβλιοθήκη</title>
</head>

<body>

    <h2> Φόρμα Εγγραφής Χρήστη </h2>


    <?php if (isset($_GET['error'])): ?>
        <p style="color: red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <form id="signupForm" action="SignupController.php" method="POST" onsubmit="return validateForm()">
        
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <label for="role">Choose Role:</label><br>
        <select id="role" name="role" required>
            <option value="">-- Choose Role --</option>
            <option value="Member">Member</option>
            <option value="Librarian">Librarian</option>
        </select><br><br>

        <label for="secret_code">special code:</label><br>
        <input type="text" id="secret_code" name="secret_code" required><br>
        <small>(Members: MEMB2026 | Librarians: LIBR2026)</small><br><br>

        <button type="submit">Sign up</button>
    </form>


    <script>
    function validateForm() {
        let username = document.getElementById('username').value.trim();
        let email = document.getElementById('email').value.trim();
        let password = document.getElementById('password').value;
        let role = document.getElementById('role').value;
        let secretCode = document.getElementById('secret_code').value.trim();

        if (username === "" || email === "" || password === "" || role === "" || secretCode === "") {
            alert("Παρακαλώ συμπληρώστε όλα τα πεδία της φόρμας.");
            return false;
        }

        if (password.length < 6) {
            alert("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
            return false;
        }

        return true;
    }
    </script>



</body>
</html>