<?php
require_once 'Signup.php';

class SignupController extends Signup {

 public function registerUser ($username, $email, $password, $role, $secretCode) {

    if (empty($username) || empty($email) || empty($password) || empty ($role) || empty($secretCode)) {
        return "Παρακαλώ συμπληρώστε όλα τα πεδία της φόρμας.";
    }

    if (!filter_var ($email, FILTER_VALIDATE_EMAIL)) {
        return "Μη έγκυρη διεύθυνση Email.";
    }

    $roleId=0;
    if ($role ==='Member' && $secretCode === 'MEMB2026') {
        $roleId = 1;
    }    
    elseif  ($role === 'Librarian' && $secretCode === 'LIBR2026') {
        $roleId = 2;
    }
    else {
        return "Ο ειδικός κωδικός εγγραφής είναι λανθασμένος για τον επιλεγμένο ρόλο.";
    }

    if ($this->checkUserExists ($username, $email)) {
        return "Το Όνομα Χρήστη ή το Email χρησιμοποιείται ήδη.";
    }

    $passwordHash = password_hash ($password, PASSWORD_DEFAULT);

    if($this->setUser ($username, $email, $passwordHash, $roleId)) {
        return "success";
    }
    else {
        return "Παρουσιάστηκε σφάλμα κατά την εγγραφή. Δοκιμάστε ξανά.";
    }
 }
}

if ($_SERVER ['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST ['username'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $role           = $_POST['role'] ?? '';
    $secretCode =trim ($_POST ['secret_code'] ?? '');

    $controller = new SIgnupController();
    $result       = $controller->registerUser ($username, $email, $password, $role, $secretCode);

    if ($result === "success") {
        header("Location: LoginView.php?signup=success");
        exit();
    }
    else {
        header("Location: SignupView.php?error=" . urlencode($result));
        exit();
    }
}

?>


