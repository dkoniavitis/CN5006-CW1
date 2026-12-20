<?php
session_start();
    
require_once 'Login.php';

class LoginController extends Login {
    public function loginUser($username, $password) {

    if (empty($username) || empty($password)) {
        return "Παρακαλώ συμπληρώστε όλα τα πεδία.";
    }
    $user = $this->getUser ($username);

    if(!$user) {
        return "Δεν βρέθηκε χρήστης με  αυτά τα στοιχεία.";
    }

    $checkPassword = password_verify($password, $user['password']);

    if ($checkPassword === false) {
        return "Λανθασμένος κωδικός πρόσβασης.";
    }

    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = $user['role_id'];

    return "success";


    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $controller = new LoginController(); 
    $result = $controller->loginUser($username, $password);

    if ($result === "success") {
        if ($_SESSION['role_id'] == 2) {
            header ("Location: AdminMainPage.php");
        }
        else {
            header ("Location: MainPage.php");
        }    
        exit();
    }
    else {
        header ("Location: LoginView.php?error=" . urlencode($result));
        exit();
    }

}